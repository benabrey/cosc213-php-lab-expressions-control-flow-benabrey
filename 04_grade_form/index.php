<?php
$score = filter_input(INPUT_GET, 'score', FILTER_VALIDATE_INT);
$score = $score ?? null;

function letter_grade(?int $s): ?string {
  if ($s === null || $s < 0 || $s > 100) return null;
  if ($s >= 90){
	if($s >= 97) return 'A+';
	if($s >= 93) return 'A';
	return 'A-';
  }
  if ($s >= 80){
	if($s >= 87) return 'B+';
	if($s >= 83) return 'B';
 	return 'B-';
  }
  if ($s >= 70){
	if($s >= 77) return 'C+';
        if($s >= 73) return 'C';
        return 'C-';
  }
  if ($s >= 60){
	if($s >= 67) return 'D+';
        if($s >= 63) return 'D';
        return 'D-';
  }
  return 'F';
}
$grade = letter_grade($score);
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Grade Calculator</title></head>
<body>
  <h1>Grade Calculator</h1>
  <form>
    <label>Score (0–100):
      <input name="score" type="number" min="0" max="100"
             value="<?= htmlspecialchars($score !== null ? (string)$score : '') ?>">
    </label>
    <button>Compute</button>
  </form>

  <?php if ($score === null): ?>
    <p>Enter a score to see the letter grade.</p>
  <?php elseif ($grade === null): ?>
    <p>Invalid score. Please enter 0–100.</p>
  <?php else: ?>
    <p>Your grade is <strong><?= $grade ?></strong>.</p>
    <?php
     switch ($grade) {
  	case 'A+': case 'A': echo "<p>Outstanding work!</p>"; break;
  	case 'A-': echo "<p>Excellent performance.</p>"; break;
  	case 'B+': case 'B': echo "<p>Good job!</p>"; break;
  	case 'B-': echo "<p>Solid effort.</p>"; break;
  	case 'C+': case 'C': echo "<p>Fair performance.</p>"; break;
  	case 'C-': echo "<p>Needs improvement.</p>"; break;
  	case 'D+': case 'D': echo "<p>Passing, but consider reviewing material.</p>"; break;
  	case 'D-': echo "<p>Just made it — seek help if needed.</p>"; break;
 	case 'F': echo "<p>Consider office hours for support.</p>"; break;
	 default: echo "<p>No remarks available.</p>";
    }
    ?>
  <?php endif; ?>
</body>
</html>
