<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

/**
 * WellnessAssessment — DASS-21 screening model.
 *
 * Handles:
 *  - Creating and linking an assessment to a counseling request
 *  - Storing the 21 question responses
 *  - Calculating Depression / Anxiety / Stress subscale scores
 *  - Applying configurable thresholds to determine assessment_status
 *  - Recording counselor review actions (confidential)
 */
class WellnessAssessment
{
    private Database $db;

    // Official DASS-21 question → subscale mapping (1-indexed)
    // Depression: items 3, 5, 10, 13, 16, 17, 21 (7 items)
    // Anxiety:    items 2, 4, 7, 9, 15, 19, 20   (7 items)
    // Stress:     items 1, 6, 8, 11, 12, 14, 18  (7 items)
    private const QUESTION_SUBSCALES = [
        1  => 'stress',
        2  => 'anxiety',
        3  => 'depression',
        4  => 'anxiety',
        5  => 'depression',
        6  => 'stress',
        7  => 'anxiety',
        8  => 'stress',
        9  => 'anxiety',
        10 => 'depression',
        11 => 'stress',
        12 => 'stress',
        13 => 'depression',
        14 => 'stress',
        15 => 'anxiety',
        16 => 'depression',
        17 => 'depression',
        18 => 'stress',
        19 => 'anxiety',
        20 => 'anxiety',
        21 => 'depression',
    ];

    // Official DASS-21 questions (text, 1-indexed)
    public const QUESTIONS = [
        1  => "I found it hard to wind down.",
        2  => "I was aware of dryness of my mouth.",
        3  => "I couldn't seem to experience any positive feeling at all.",
        4  => "I experienced breathing difficulty (e.g. excessively rapid breathing, breathlessness in the absence of physical exertion).",
        5  => "I found it difficult to work up the initiative to do things.",
        6  => "I tended to over-react to situations.",
        7  => "I experienced trembling (e.g. in the hands).",
        8  => "I felt that I was using a lot of nervous energy.",
        9  => "I was worried about situations in which I might panic and make a fool of myself.",
        10 => "I felt that I had nothing to look forward to.",
        11 => "I found myself getting agitated.",
        12 => "I found it difficult to relax.",
        13 => "I felt down-hearted and blue.",
        14 => "I was intolerant of anything that kept me from getting on with what I was doing.",
        15 => "I felt I was close to panic.",
        16 => "I was unable to become enthusiastic about anything.",
        17 => "I felt I wasn't worth much as a person.",
        18 => "I felt that I was rather touchy.",
        19 => "I was aware of the action of my heart in the absence of physical exertion (e.g. sense of heart rate increase, heart missing a beat).",
        20 => "I felt scared without any good reason.",
        21 => "I felt that life was meaningless.",
    ];

    public const RESPONSE_LABELS = [
        0 => 'Did not apply to me at all',
        1 => 'Applied to me to some degree, or some of the time',
        2 => 'Applied to me to a considerable degree, or a good part of time',
        3 => 'Applied to me very much, or most of the time',
    ];

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    // ------------------------------------------------------------------
    // Getters
    // ------------------------------------------------------------------

    public function getQuestionSubscales(): array
    {
        return self::QUESTION_SUBSCALES;
    }

    // ------------------------------------------------------------------
    // Create / Link assessment to a counseling request
    // ------------------------------------------------------------------

    /**
     * Create a "Not Taken" placeholder assessment row when a request is submitted.
     * Returns the new assessment ID.
     */
    public function createForRequest(int $requestId, int $studentId): int
    {
        $this->db->query(
            "INSERT INTO wellness_assessments
                (request_id, student_id, assessment_status)
             VALUES (?, ?, 'Not Taken')",
            [$requestId, $studentId]
        );
        return (int) $this->db->lastInsertId();
    }

    /**
     * Create and submit a completed DASS-21 assessment directly linked to a request.
     * Calculates Depression, Anxiety, and Stress scores and saves answers atomically.
     *
     * @param int $requestId
     * @param int $studentId
     * @param array $answers [ 1..21 => 0..3 ]
     * @return array ['assessment_id' => int, 'assessment_status' => string]
     */
    public function createAndSubmitForRequest(int $requestId, int $studentId, array $answers): array
    {
        $existing = $this->findByRequestId($requestId);
        if ($existing) {
            $assessmentId = (int) $existing['id'];
        } else {
            $assessmentId = $this->createForRequest($requestId, $studentId);
        }

        $status = $this->submitAnswers($assessmentId, $studentId, $answers);

        return [
            'assessment_id'     => $assessmentId,
            'assessment_status' => $status,
        ];
    }

    /**
     * Submit a completed DASS-21 assessment.
     * $answers = [ question_no => response_value (0-3), ... ]  (21 entries)
     *
     * Returns the assessment status after applying thresholds.
     */
    public function submitAnswers(int $assessmentId, int $studentId, array $answers): string
    {
        // Validate and clean answers
        $clean = [];
        foreach (self::QUESTION_SUBSCALES as $qNo => $subscale) {
            $val = isset($answers[$qNo]) ? (int) $answers[$qNo] : 0;
            $val = max(0, min(3, $val));
            $clean[$qNo] = ['value' => $val, 'subscale' => $subscale];
        }

        // Calculate scores (DASS-21 multiplies raw sum × 2)
        $scores = ['depression' => 0, 'anxiety' => 0, 'stress' => 0];
        foreach ($clean as $qNo => $item) {
            $scores[$item['subscale']] += $item['value'];
        }
        $depressionScore = $scores['depression'] * 2;
        $anxietyScore    = $scores['anxiety']    * 2;
        $stressScore     = $scores['stress']     * 2;

        // Determine status using configurable thresholds
        $thresholds   = $this->getThresholds();
        $requiresReview = false;

        if ($depressionScore >= $thresholds['depression']) $requiresReview = true;
        if ($anxietyScore    >= $thresholds['anxiety'])    $requiresReview = true;
        if ($stressScore     >= $thresholds['stress'])     $requiresReview = true;

        $newStatus = $requiresReview ? 'Review Required' : 'Completed';

        // Upsert assessment row
        $this->db->query(
            "UPDATE wellness_assessments
             SET depression_score = ?,
                 anxiety_score    = ?,
                 stress_score     = ?,
                 assessment_status = ?,
                 consent_given    = 1,
                 submitted_at     = NOW()
             WHERE id = ? AND student_id = ?",
            [
                $depressionScore, $anxietyScore, $stressScore,
                $newStatus,
                $assessmentId, $studentId
            ]
        );

        // Delete old answers (idempotent resubmission safety)
        $this->db->query(
            "DELETE FROM wellness_assessment_answers WHERE assessment_id = ?",
            [$assessmentId]
        );

        // Insert new answers
        foreach ($clean as $qNo => $item) {
            $this->db->query(
                "INSERT INTO wellness_assessment_answers
                    (assessment_id, question_no, response_value, subscale)
                 VALUES (?, ?, ?, ?)",
                [$assessmentId, $qNo, $item['value'], $item['subscale']]
            );
        }

        return $newStatus;
    }

    // ------------------------------------------------------------------
    // Read
    // ------------------------------------------------------------------

    public function findByRequestId(int $requestId): ?array
    {
        return $this->db->fetchOne(
            "SELECT * FROM wellness_assessments WHERE request_id = ?",
            [$requestId]
        );
    }

    public function findById(int $id): ?array
    {
        return $this->db->fetchOne(
            "SELECT wa.*,
                    CONCAT(s.first_name,' ',s.last_name) AS student_name,
                    s.student_number, s.course, s.year_level
             FROM wellness_assessments wa
             JOIN students s ON s.id = wa.student_id
             WHERE wa.id = ?",
            [$id]
        );
    }

    /** Fetch all 21 answers for an assessment (ordered by question_no). */
    public function getAnswers(int $assessmentId): array
    {
        return $this->db->fetchAll(
            "SELECT * FROM wellness_assessment_answers
             WHERE assessment_id = ?
             ORDER BY question_no ASC",
            [$assessmentId]
        );
    }

    /** Fetch the latest counselor review for an assessment. */
    public function getLatestReview(int $assessmentId): ?array
    {
        return $this->db->fetchOne(
            "SELECT war.*,
                    CONCAT(c.first_name,' ',c.last_name) AS counselor_name
             FROM wellness_assessment_reviews war
             JOIN counselors c ON c.id = war.counselor_id
             WHERE war.assessment_id = ?
             ORDER BY war.reviewed_at DESC
             LIMIT 1",
            [$assessmentId]
        );
    }

    /**
     * Build an assessment summary keyed by request_id for bulk display.
     * Used in the counselor All Requests table to show the Assessment column.
     *
     * $requestIds: list of counseling_request IDs
     */
    public function getStatusMapForRequests(array $requestIds): array
    {
        if (empty($requestIds)) {
            return [];
        }
        $placeholders = implode(',', array_fill(0, count($requestIds), '?'));
        $rows = $this->db->fetchAll(
            "SELECT request_id, assessment_status, depression_score, anxiety_score, stress_score
             FROM wellness_assessments
             WHERE request_id IN ($placeholders)",
            $requestIds
        );
        $map = [];
        foreach ($rows as $row) {
            $map[(int) $row['request_id']] = $row;
        }
        return $map;
    }

    // ------------------------------------------------------------------
    // Counselor Review & Additional Confidential Notes
    // ------------------------------------------------------------------

    /**
     * Save a new counselor review record.
     * Reviews are permanently locked and read-only once created.
     * Uses a database transaction.
     */
    public function saveReview(
        int    $assessmentId,
        int    $counselorId,
        string $concernLevel,
        string $action,
        string $notes
    ): int {
        // Enforce permanent read-only: do not allow updating or overwriting an existing review
        $existing = $this->db->fetchOne(
            "SELECT id FROM wellness_assessment_reviews WHERE assessment_id = ?",
            [$assessmentId]
        );
        if ($existing) {
            throw new \RuntimeException('This assessment review has already been finalized and cannot be modified.');
        }

        $this->db->beginTransaction();
        try {
            $this->db->query(
                "INSERT INTO wellness_assessment_reviews
                    (assessment_id, counselor_id, concern_level, counselor_action, confidential_notes, reviewed_at)
                 VALUES (?, ?, ?, ?, ?, NOW())",
                [$assessmentId, $counselorId, $concernLevel, $action, $notes]
            );
            $reviewId = (int) $this->db->lastInsertId();

            // Update assessment_status
            $newStatus = ($action === 'Mark as Reviewed') ? 'Reviewed' : 'Under Review';
            $this->db->query(
                "UPDATE wellness_assessments SET assessment_status = ? WHERE id = ?",
                [$newStatus, $assessmentId]
            );

            $this->db->commit();
            return $reviewId;
        } catch (\Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    /**
     * Add an additional confidential note linked to an existing review.
     * Uses a database transaction. Append-only: notes cannot be updated or deleted.
     */
    public function addReviewNote(
        int    $assessmentId,
        int    $reviewId,
        int    $counselorId,
        string $noteContent
    ): int {
        $noteContent = trim($noteContent);
        if ($noteContent === '') {
            throw new \InvalidArgumentException('Note content cannot be empty.');
        }

        // Verify review exists
        $review = $this->db->fetchOne(
            "SELECT id FROM wellness_assessment_reviews WHERE id = ? AND assessment_id = ?",
            [$reviewId, $assessmentId]
        );
        if (!$review) {
            throw new \RuntimeException('Associated assessment review not found.');
        }

        $this->db->beginTransaction();
        try {
            $this->db->query(
                "INSERT INTO wellness_assessment_review_notes
                    (review_id, assessment_id, counselor_id, note_content, created_at)
                 VALUES (?, ?, ?, ?, NOW())",
                [$reviewId, $assessmentId, $counselorId, $noteContent]
            );
            $noteId = (int) $this->db->lastInsertId();

            $this->db->commit();
            return $noteId;
        } catch (\Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    /**
     * Fetch all additional confidential notes for an assessment, ordered newest to oldest.
     */
    public function getReviewNotes(int $assessmentId): array
    {
        return $this->db->fetchAll(
            "SELECT warn.*,
                    CONCAT(c.first_name, ' ', c.last_name) AS counselor_name
             FROM wellness_assessment_review_notes warn
             JOIN counselors c ON c.id = warn.counselor_id
             WHERE warn.assessment_id = ?
             ORDER BY warn.created_at DESC, warn.id DESC",
            [$assessmentId]
        );
    }

    /**
     * Allow a counselor to manually flag an assessment for review
     * even if it was originally marked 'Completed'.
     */
    public function flagForReview(int $assessmentId): void
    {
        $this->db->query(
            "UPDATE wellness_assessments
             SET assessment_status = 'Review Required'
             WHERE id = ? AND assessment_status IN ('Completed','Not Taken')",
            [$assessmentId]
        );
    }

    // ------------------------------------------------------------------
    // Thresholds
    // ------------------------------------------------------------------

    public function getThresholds(): array
    {
        $rows = $this->db->fetchAll(
            "SELECT subscale, review_threshold FROM wellness_screening_config"
        );
        $map = ['depression' => 10, 'anxiety' => 8, 'stress' => 16]; // safe defaults
        foreach ($rows as $r) {
            $map[$r['subscale']] = (int) $r['review_threshold'];
        }
        return $map;
    }
}
