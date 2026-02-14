<?php
/* 1) EVEN NUMBERS (1 to 50) USING foreach */
$numbers = range(1, 50);
$evenNumbers = "Even Numbers: ";

foreach ($numbers as $num) {
    if ($num % 2 == 0) {
        $evenNumbers .= $num . " - ";
    }
}

/* Remove the last " - " (3 characters) so the final number has no trailing separator */
$evenNumbers = substr($evenNumbers, 0, -3);


/* 2) FORM USING HEREDOC (Bootstrap + accessibility) */
$form = <<<FORM
<form>
    <div class="mb-3">
        <label for="emailAddress" class="form-label">Email address</label>
        <input
            type="email"
            class="form-control"
            id="emailAddress"
            aria-describedby="emailHelp"
            placeholder="name@example.com"
        >
    </div>

    <div class="mb-3">
        <label for="exampleTextarea" class="form-label">Example textarea</label>
        <textarea
            class="form-control"
            id="exampleTextarea"
            rows="4"
        ></textarea>
    </div>
</form>
FORM;


/* 3) TABLE FUNCTION (rows x columns) WITH BOOTSTRAP BORDERS */
function createTable($rows, $columns) {
    $table = '<table class="table table-bordered">';

    for ($r = 1; $r <= $rows; $r++) {
        $table .= "<tr>";

        for ($c = 1; $c <= $columns; $c++) {
            $table .= "<td>Row {$r}, Col {$c}</td>";
        }

        $table .= "</tr>";
    }

    $table .= "</table>";
    return $table;
}
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>PHP Assignment</title>
</head>

<body class="container">
    <?php
        echo $evenNumbers;
        echo $form;
        echo createTable(8, 6);
    ?>
</body>
</html>
