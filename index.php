<?php
    session_start();
    if(isset($_POST['add']) && !empty($_POST['task'])) {
        if(!isset($_SESSION["tasks"])) {
            $_SESSION["tasks"] = [];
        }
        $task = $_POST['task'];
        array_push($_SESSION["tasks"], $task);
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body>
    <form action="index.php" method="post">
        <input type="text" name="task" placeholder="task" class="bg-gray-400 m-2 p-1 rounded focus:outline-white focus:shadow-[0_0_5px_]">
<button type="submit" name="add" class="bg-green-500 px-2 py-1 rounded text-white hover:text-green-500 hover:bg-white hover:shadow-[0_0_5px] transition-all duration-[0.2s] active:shadow-none">add</button>
    </form>
</body>
</html>
<?php
    if(isset($_SESSION["tasks"]) && !empty($_SESSION["tasks"])) {
        echo "<ul>";
        foreach($_SESSION["tasks"] as $index=>$task) {
            echo "<li>" . $task . "<form action='index.php' method='post'><button type='submit' name='delete' value='{$index}'>delete</button></form></li>";
        }
        echo "</ul>";
    }

    if (isset($_POST['delete'])) {
    $index = $_POST['delete'];
    unset($_SESSION["tasks"][$index]);
    $_SESSION["tasks"] = array_values($_SESSION["tasks"]);
}