<?php
class Student {
    public string $id;
    public string $fullname;
    public string $gender;
    public int $birthYear;
    public float $html;
    public float $css;
    public float $php;
    public string $mclass;

    public function __construct(
        string $id = '',
        string $fullname = '',
        string $gender = '',
        int $birthYear = 2005,
        float $html = 0,
        float $css = 0,
        float $php = 0,
        string $mclass = ''
    ) {
        $this->id = $id;
        $this->fullname = $fullname;
        $this->gender = $gender;
        $this->birthYear = $birthYear;
        $this->html = $html;
        $this->css = $css;
        $this->php = $php;
        $this->mclass = $mclass;
    }

    public function getAge(): int {
        return (int)date('Y') - $this->birthYear;
    }

    public function getTotal(): float {
        return $this->html + $this->css + $this->php;
    }

    public function getAverage(): float {
        return round($this->getTotal() / 3, 2);
    }

    public function getRank(): string {
        $avg = $this->getAverage();
        if ($avg >= 8.5) return 'Giỏi';
        if ($avg >= 7.0) return 'Khá';
        if ($avg >= 5.0) return 'Trung bình';
        return 'Yếu';
    }

    public function getScholarship(): string {
        return ($this->getAverage() >= 8.5) ? 'Có' : 'Không';
    }

    public function showInfo(): void {
        echo "<tr>
            <td>" . htmlspecialchars($this->id) . "</td>
            <td>" . htmlspecialchars($this->fullname) . "</td>
            <td>" . htmlspecialchars($this->gender) . "</td>
            <td>" . $this->birthYear . "</td>
            <td>" . $this->getAge() . "</td>
            <td>" . $this->html . "</td>
            <td>" . $this->css . "</td>
            <td>" . $this->php . "</td>
            <td>" . $this->getTotal() . "</td>
            <td>" . $this->getAverage() . "</td>
            <td>" . $this->getRank() . "</td>
            <td>" . $this->getScholarship() . "</td>
        </tr>";
    }
}