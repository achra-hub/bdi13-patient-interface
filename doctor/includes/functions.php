<?php
declare(strict_types=1);

/**
 * Shared domain helpers: BDI-13 severity classification and dashboard statistics.
 */

require_once __DIR__ . '/../config/database.php';

/**
 * Classify a BDI-13 total score using the official thresholds.
 *
 * 0–4   No Depression
 * 5–7   Mild Depression
 * 8–15  Moderate Depression
 * 16+   Severe Depression
 */
function classify_severity(int $score): array
{
    if ($score <= 4) {
        return ['label' => 'No Depression', 'key' => 'none'];
    }

    if ($score <= 7) {
        return ['label' => 'Mild Depression', 'key' => 'mild'];
    }

    if ($score <= 15) {
        return ['label' => 'Moderate Depression', 'key' => 'moderate'];
    }

    return ['label' => 'Severe Depression', 'key' => 'severe'];
}

function severity_badge(int $score): string
{
    $severity = classify_severity($score);

    return '<span class="badge badge--' . e($severity['key']) . '">' . e($severity['label']) . '</span>';
}

/** Aggregate statistics displayed on the dashboard cards. */
function dashboard_stats(PDO $pdo): array
{
    $stats = $pdo->query(
        "SELECT
            (SELECT COUNT(*) FROM patients)                                                          AS total_patients,
            (SELECT COUNT(*) FROM assessments WHERE DATE(taken_at) = CURDATE())                      AS today_assessments,
            (SELECT COUNT(*) FROM assessments WHERE status = 'completed')                            AS completed_assessments,
            (SELECT ROUND(AVG(total_score), 1) FROM assessments WHERE status = 'completed')          AS average_score,
            (SELECT MAX(total_score) FROM assessments WHERE status = 'completed')                    AS highest_score,
            (SELECT MIN(total_score) FROM assessments WHERE status = 'completed')                    AS lowest_score,
            (SELECT COUNT(*) FROM assessments
               WHERE status = 'completed' AND total_score BETWEEN 8 AND 15)                          AS moderate_cases,
            (SELECT COUNT(*) FROM assessments
               WHERE status = 'completed' AND total_score >= 16)                                     AS severe_cases"
    )->fetch();

    return $stats ?: [];
}

/** Most recent assessments with patient identity, newest first. */
function recent_assessments(PDO $pdo, int $limit = 8): array
{
    $stmt = $pdo->prepare(
        'SELECT a.id, a.total_score, a.status, a.taken_at,
                p.id AS patient_id, p.medical_record_number, p.first_name, p.last_name,
                TIMESTAMPDIFF(YEAR, p.date_of_birth, CURDATE()) AS age, p.gender
           FROM assessments a
           JOIN patients p ON p.id = a.patient_id
          ORDER BY a.taken_at DESC
          LIMIT :lim'
    );
    $stmt->bindValue(':lim', $limit, PDO::PARAM_INT);
    $stmt->execute();

    return $stmt->fetchAll();
}

/** Chronological list of today's assessment activity. */
function today_activity(PDO $pdo, int $limit = 6): array
{
    $stmt = $pdo->prepare(
        'SELECT a.id, a.total_score, a.status, a.taken_at,
                p.first_name, p.last_name
           FROM assessments a
           JOIN patients p ON p.id = a.patient_id
          WHERE DATE(a.taken_at) = CURDATE()
          ORDER BY a.taken_at DESC
          LIMIT :lim'
    );
    $stmt->bindValue(':lim', $limit, PDO::PARAM_INT);
    $stmt->execute();

    return $stmt->fetchAll();
}

function format_date(?string $datetime): string
{
    return $datetime ? date('M j, Y', strtotime($datetime)) : '—';
}

function format_time(?string $datetime): string
{
    return $datetime ? date('H:i', strtotime($datetime)) : '—';
}
