
<?php
session_start();
if (!isset($_SESSION["user"])) {
   header("Location: login.php");
   exit();
}

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if (isset($_GET['id']) && isset($_GET['quantity'])) {
    $item_id = $_GET['id'];
    $quantity = $_GET['quantity'];
    if (array_key_exists($item_id, $_SESSION['cart'])) {
        $_SESSION['cart'][$item_id] += $quantity;
    } else {
        $_SESSION['cart'][$item_id] = $quantity;
    }
}

if (isset($_GET['delete'])) {
    $item_id_to_delete = $_GET['delete'];
    unset($_SESSION['cart'][$item_id_to_delete]);
}

$conn = new mysqli("localhost", "root", "", "food_ordering_system");
$sql = "SELECT * FROM menu_items";
$result = $conn->query($sql);
$cart_items = $_SESSION['cart'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Food Ordering System - Menu</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.0.3/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8fafc;
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 25px rgba(0, 0, 0, 0.1);
        }
        .button:hover {
            background-color: #34d399;
        }
        .header-gradient {
            background: linear-gradient(to right, #6366f1, #3b82f6);
        }
        .checkout-btn:hover {
            background-color: #10b981;
            transform: scale(1.05);
        }
    </style>
</head>
<body class="font-sans text-gray-800">

    <header class="header-gradient text-white text-center py-6">
        <h1 class="text-4xl font-extrabold">Welcome to SMVITM Canteen</h1>
        <a href="logout.php"><button> logout </button></a>
        <p class="text-lg">Order your favorite meals with just a click!</p>
    </header>

    <div class="container mx-auto mt-10 p-6">
        <h2 class="text-3xl font-bold text-center text-blue-700 mb-8">Our Delicious Menu</h2>

        <!-- Menu Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
            <?php while ($item = $result->fetch_assoc()): ?>
                <div class="card bg-white shadow-md rounded-lg overflow-hidden transition-transform transform hover:scale-105">
                    <img src="<?= $item['image'] ?>" alt="<?= $item['name'] ?>" class="w-full h-48 object-cover">
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-700"><?= $item['name'] ?></h3>
                        <p class="text-gray-500 mt-2"><?= $item['description'] ?></p>
                        <p class="text-lg font-bold text-green-500 mt-4">₹<?= $item['price'] ?></p>

                        <form action="menu.php" method="GET" class="mt-6 flex items-center space-x-4">
                            <input type="hidden" name="id" value="<?= $item['id'] ?>">
                            <input type="number" name="quantity" value="1" min="1" class="border border-gray-300 rounded-lg p-2 w-16">
                            <button type="submit" class="button bg-gradient-to-r from-blue-500 to-purple-500 text-white px-4 py-2 rounded-lg w-full text-center font-bold transform transition hover:scale-105">
                                Add to Cart
                            </button>
                        </form>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>

        <!-- Cart Section -->
        <h2 class="text-2xl font-bold mt-12 text-center text-blue-700">Your Cart</h2>
        <?php if (count($cart_items) > 0): ?>
            <div class="bg-white shadow-lg rounded-lg p-6 mt-6">
                <table class="w-full text-center table-auto">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="border p-4">Item</th>
                            <th class="border p-4">Quantity</th>
                            <th class="border p-4">Price</th>
                            <th class="border p-4">Total</th>
                            <th class="border p-4">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $total_price = 0;
                        foreach ($cart_items as $item_id => $quantity):
                            $sql = "SELECT * FROM menu_items WHERE id = $item_id";
                            $result = $conn->query($sql);
                            $item = $result->fetch_assoc();
                            if ($item):
                                $item_total = $item['price'] * $quantity;
                                $total_price += $item_total;
                        ?>
                            <tr class="hover:bg-gray-100">
                                <td class="border p-4"><?= $item['name'] ?></td>
                                <td class="border p-4"><?= $quantity ?></td>
                                <td class="border p-4">₹<?= $item['price'] ?></td>
                                <td class="border p-4">₹<?= $item_total ?></td>
                                <td class="border p-4">
                                    <a href="menu.php?delete=<?= $item_id ?>" class="text-red-500 hover:text-red-700">Delete</a>
                                </td>
                            </tr>
                        <?php endif; endforeach; ?>
                        <tr>
                            <td colspan="3" class="border p-4 font-bold text-right">Total:</td>
                            <td colspan="2" class="border p-4 font-bold text-lg">₹<?= $total_price ?></td>
                        </tr>
                    </tbody>
                </table>
                <a href="checkout.php" class="checkout-btn bg-green-500 text-white px-6 py-3 rounded-lg mt-6 block text-center font-bold transform transition hover:scale-105">
                    Proceed to Checkout
                </a>
            </div>
        <?php else: ?>
            <p class="mt-4 text-center text-gray-500">Your cart is empty. Start adding some delicious meals!</p>
        <?php endif; ?>
    </div>

</body>
</html>


