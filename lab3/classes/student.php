<?php

class Student
{
    public string $studentId;
    public string $fullName;
    public string $gender;
    public int $birthYear;
    public float $scoreHtml;
    public float $scoreCss;
    public float $scorePhp;

    public function __construct(
        string $studentId,
        string $fullName,
        string $gender,
        int $birthYear,
        float $scoreHtml,
        float $scoreCss,
        float $scorePhp
    ) {
        $this->studentId = $studentId;
        $this->fullName = $fullName;
        $this->gender = $gender;
        $this->birthYear = $birthYear;
        $this->scoreHtml = $scoreHtml;
        $this->scoreCss = $scoreCss;
        $this->scorePhp = $scorePhp;
    }

    public function getTotalScore(): float
    {
        return $this->scoreHtml + $this->scoreCss + $this->scorePhp;
    }

    public function getAge(): int
    {
        $currentYear = (int)date('Y');
        return max(0, $currentYear - $this->birthYear);
    }

    public function getAverage(): float
    {
        return round($this->getTotalScore() / 3, 2);
    }

    public function getRank(): string
    {
        $avg = $this->getAverage();

        if ($avg >= 9.0) {
            return "Xuất sắc";
        }
        if ($avg >= 8.0) {
            return "Giỏi";
        }
        if ($avg >= 6.5) {
            return "Khá";
        }
        if ($avg >= 5.0) {
            return "Trung bình";
        }
        return "Yếu";
    }

    public function getScholarship(): string
    {
        // Đạt học bổng khi điểm TB >= 8.0 và không môn nào dưới 6.5
        if (
            $this->getAverage() >= 8.0
            && $this->scoreHtml >= 6.5
            && $this->scoreCss >= 6.5
            && $this->scorePhp >= 6.5
        ) {
            return "Đạt";
        }
        return "Không đạt";
    }

    public function showInfo(): void
    {
        $avg = $this->getAverage();
        $rank = $this->getRank();
        $scholarship = $this->getScholarship();
        $badgeClass = $scholarship === "Đạt" ? "bg-success" : "bg-secondary";

        echo '<tr>';
        echo '<td>' . htmlspecialchars($this->studentId) . '</td>';
        echo '<td>' . htmlspecialchars($this->fullName) . '</td>';
        echo '<td>' . htmlspecialchars($this->gender) . '</td>';
        echo '<td>' . $this->birthYear . '</td>';
        echo '<td>' . $this->getAge() . '</td>';
        echo '<td>' . $this->scoreHtml . '</td>';
        echo '<td>' . $this->scoreCss . '</td>';
        echo '<td>' . $this->scorePhp . '</td>';
        echo '<td>' . $this->getTotalScore() . '</td>';
        echo '<td>' . $avg . '</td>';
        echo '<td>' . htmlspecialchars($rank) . '</td>';
        echo '<td><span class="badge ' . $badgeClass . '">' . htmlspecialchars($scholarship) . '</span></td>';
        echo '</tr>';
    }
}