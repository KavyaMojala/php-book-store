<?php
session_start();
include 'db.php';
if(!isset($_SESSION['email'])){
    header("Location: login.php");
    exit();
} 
?>

<h2>
    Welcome to the Book Store,
    <?php echo htmlspecialchars($_SESSION['username']); ?> 👋
</h2>

<?php

if(isset($_POST['add_book'])){
    $book_name = $_POST['book_name'];
    $author_name = $_POST['author_name'];
    $price = $_POST['price'];
    $user_id = $_SESSION['user_id'];

    $query = "INSERT INTO books (book_name, author_name, price,user_id) VALUES ('$book_name', '$author_name', '$price', '$user_id')";
    mysqli_query($connection, $query);
    echo "<script>alert('Book added successfully');</script>";
}
  

if(isset($_POST['delete_id'])){
    $book_id = $_POST['delete_id'];
    $user_id = $_SESSION['user_id'];
    $delete_query = "DELETE FROM books WHERE book_id = '$book_id' AND user_id = '$user_id'";
    mysqli_query($connection, $delete_query);
    echo "<script>alert('Book deleted successfully');</script>";
    header("Location: welcome.php");
    exit();

}

$edit_data = null;
if(isset($_GET['edit_id'])){
    $book_id = $_GET['edit_id'];
    $user_id = $_SESSION['user_id'];
    $edit_query = "SELECT * FROM books WHERE book_id='$book_id' AND user_id='$user_id'";
    $edit_result = mysqli_query($connection, $edit_query);
        $edit_data = mysqli_fetch_assoc($edit_result);
    }


if(isset($_POST['update_book'])){
    $book_id = $_POST['book_id'];
    $book_name = $_POST['book_name'];
    $author_name = $_POST['author_name'];
    $price = $_POST['price'];
    $user_id = $_SESSION['user_id'];

    $update_query = "UPDATE books SET book_name='$book_name', author_name='$author_name', price='$price' WHERE book_id='$book_id' AND user_id='$user_id'";
    mysqli_query($connection, $update_query);
    echo "<script>alert('Book updated successfully'); window.location='welcome.php';</script>";
}

$user_id = $_SESSION['user_id'];
$result = mysqli_query($connection, "SELECT * FROM books WHERE user_id= $user_id");


?>



<a href="logout.php">Logout</a>

<hr>

<form method="POST">

<?php if($edit_data): ?>
    <input type="hidden" name="book_id" value="<?php echo $edit_data['book_id']; ?>">
<?php endif; ?>

<input type="text" name="book_name"
       value="<?php echo $edit_data ? htmlspecialchars($edit_data['book_name']) : ''; ?>"
       placeholder="Book Name" required><br><br>

<input type="text" name="author_name"
       value="<?php echo $edit_data ? htmlspecialchars($edit_data['author_name']) : ''; ?>"
       placeholder="Author Name" required><br><br>

<input type="number" name="price"
       value="<?php echo $edit_data ? htmlspecialchars($edit_data['price']) : ''; ?>"
       placeholder="Price" required><br><br>

<?php if($edit_data): ?>
    <input type="submit" name="update_book" value="Update Book">
    <a href="welcome.php">Cancel</a>
<?php else: ?>
    <input type="submit" name="add_book" value="Add Book">
<?php endif; ?>

</form>


<hr>

<table border="1">
    <tr>
        <th>ID</th>
        <th>Book Name</th>
        <th>Author Name</th>
        <th>Price</th>
        <th>Action</th>
    </tr>
    <?php while($row = mysqli_fetch_assoc($result)) { ?>
    <tr>
        <td><?php echo $row['book_id']; ?></td>
        <td><?php echo $row['book_name']; ?></td>
        <td><?php echo $row['author_name']; ?></td>
        <td><?php echo $row['price']; ?></td>
        <td>
            <a href="welcome.php?edit_id=<?php echo $row['book_id']; ?>">Edit</a>
            <form method="POST" action="">
                <input type="hidden" name="delete_id" value="<?php echo $row['book_id']; ?>">
                <button type="submit">Delete</button>
            </form>
        </td>
    </tr>
    <?php } ?>

