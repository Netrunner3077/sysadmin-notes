<?php

declare(strict_types=1);

namespace App\Models;

use PDO;

final class QuizRepository
{
    public function __construct(private readonly PDO $pdo)
    {
    }

    public function forChapter(int $chapterId): array
    {
        $statement = $this->pdo->prepare(
            'SELECT id, question, options, explanation, sort_order
             FROM quiz_questions
             WHERE chapter_id = :chapter_id
             ORDER BY sort_order, id'
        );
        $statement->execute(['chapter_id' => $chapterId]);

        $questions = [];
        foreach ($statement->fetchAll() as $row) {
            $options = json_decode((string) $row['options'], true);
            $row['options'] = is_array($options) ? array_values($options) : [];
            $questions[] = $row;
        }

        return $questions;
    }

    public function grade(int $chapterId, array $answers): array
    {
        $statement = $this->pdo->prepare(
            'SELECT id, correct_index, explanation
             FROM quiz_questions
             WHERE chapter_id = :chapter_id
             ORDER BY sort_order, id'
        );
        $statement->execute(['chapter_id' => $chapterId]);
        $rows = $statement->fetchAll();

        $score = 0;
        $details = [];
        foreach ($rows as $row) {
            $questionId = (int) $row['id'];
            $given = isset($answers[$questionId]) && is_scalar($answers[$questionId])
                ? (int) $answers[$questionId]
                : -1;
            $correct = $given === (int) $row['correct_index'];
            if ($correct) {
                $score++;
            }
            $details[] = [
                'question_id' => $questionId,
                'correct' => $correct,
                'given' => $given,
                'correct_index' => (int) $row['correct_index'],
                'explanation' => $row['explanation'],
            ];
        }

        return [
            'score' => $score,
            'total' => count($rows),
            'passed' => $rows !== [] && $score === count($rows),
            'details' => $details,
        ];
    }
}
