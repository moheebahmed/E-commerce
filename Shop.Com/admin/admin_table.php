<?php
    // <!--  session  -->
session_start();
session_destroy();
include('./inc/function.php');

    // <!-- db connection  -->
$conn = db_connection();

$sql = "SELECT * FROM products";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">

<?php
headLinks()
?>

<body>

    <!-- function code  -->
    <?php
    loadHeader()
    ?>

    <div class="parent_container">
        <?php
        sessionMessage()
        ?>
        <div class="add-button">
            <a href="product_form.php" class="add"><i class="fa fa-plus" aria-hidden="true"></i> ADD</a>
        </div>
        <h3>Product Table Form</h3>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Product Name</th>
                    <th>Product Image</th>
                    <th>Price</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                ?>
                        <tr>
                            <td><?= $row['id']; ?></td>
                            <td><?= $row['product_name']; ?></td>
                            <td><img src="uploads/<?= $row['product_img']; ?>" style="height: 80px;"></td>

                            <td>$<?= $row['price']; ?></td>
                            <td>
                                <a href="product_edit.php?id=<?= $row['id']; ?>" style="padding: 6px 10px; background: #007bff; color: white; border-radius: 5px;"><i class="fas fa-edit"></i>Edit</a>
                                <a href="product_delete.php?id=<?= $row['id']; ?>" style="padding: 6px 10px; background: #dc3545; color: white; border-radius: 5px; margin-left: 10px;"><i class="fa fa-trash" aria-hidden="true"></i> Delete</a>
                            </td>
                        </tr>
                <?php
                    }
                }
                $conn->close();
                ?>
            </tbody>
        </table>
    </div>
    

    <!-- --footer----- -->
    <?php footer() ?>

    <!-- ---jqueryLink---- -->
    <?php jqueryLink() ?>
    <!-- ------- -->

</body>

</html>