<?php
require_once 'Database.php';

class ExcuseLetter extends Database
{
    public function submitExcuseLetter($studentId, $courseId, $reason, $filePath = null)
    {
        $sql = "INSERT INTO excuse_letters (student_id, course_id, reason, file_path) 
                VALUES (?, ?, ?, ?)";
        return $this->executeNonQuery($sql, [$studentId, $courseId, $reason, $filePath]);
    }

    public function getExcuseLettersByStudent($studentId)
    {
        $sql = "SELECT el.*, c.course_name, c.year_level 
                FROM excuse_letters el
                JOIN courses c ON el.course_id = c.id
                WHERE el.student_id = ?
                ORDER BY el.submitted_at DESC";
        return $this->executeQuery($sql, [$studentId]);
    }
}
