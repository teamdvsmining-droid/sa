<?php
session_start();
include '../includes/db.php';

// Pagination setup
$perPage = 10;
$page = isset($_GET['page']) && is_numeric($_GET['page']) && $_GET['page'] > 0 ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $perPage;

// Search
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$searchSql = '';
$searchParams = [];
if ($search !== '') {
    $searchSql = "WHERE name LIKE ? OR sku LIKE ? OR description LIKE ?";
    $like = '%' . $search . '%';
    $searchParams = [$like, $like, $like];
}

// Count total products for pagination (with search)
if ($searchSql) {
    $stmt = $conn->prepare("SELECT COUNT(*) as cnt FROM products $searchSql");
    $stmt->bind_param("sss", ...$searchParams);
    $stmt->execute();
    $res = $stmt->get_result();
    $totalRows = $res ? (int)$res->fetch_assoc()['cnt'] : 0;
    $stmt->close();
} else {
    $totalRes = $conn->query("SELECT COUNT(*) as cnt FROM products");
    $totalRows = $totalRes ? (int)$totalRes->fetch_assoc()['cnt'] : 0;
}
$totalPages = ceil($totalRows / $perPage);

// Fetch products for current page (with search)
if ($searchSql) {
    $stmt = $conn->prepare("SELECT * FROM products $searchSql ORDER BY id DESC LIMIT $perPage OFFSET $offset");
    $stmt->bind_param("sss", ...$searchParams);
    $stmt->execute();
    $products = $stmt->get_result();
} else {
    $products = $conn->query("SELECT * FROM products ORDER BY id DESC LIMIT $perPage OFFSET $offset");
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>All Products</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
</head>
<body>
<?php include 'includes/navbar.php'; ?>

<div class="max-w-7xl mx-auto px-4 py-8 lg:ml-64">
  <h1 class="text-2xl font-bold mb-6 text-[#388e1f]">All Products</h1>

  <!-- Search Form -->
  <form method="get" class="mb-6 flex flex-row gap-2 items-center justify-center max-w-full" style="max-width:480px;margin:auto;">
    <input
      type="text"
      name="search"
      value="<?= htmlspecialchars($search) ?>"
      placeholder="Search products…"
      class="flex-1 px-4 py-2 border border-[#6bc94f] rounded-l-full rounded-r-none focus:outline-none focus:ring-2 focus:ring-[#6bc94f] text-gray-700 bg-white"
      style="min-width:0;"
    />
    <button type="submit"
      class="px-5 py-2 bg-[#6bc94f] text-white font-semibold rounded-r-full rounded-l-none flex items-center justify-center hover:bg-[#5aad45] transition"
      style="height:42px;">
      <i class="fa fa-search mr-2"></i> Search
    </button>
    <?php if ($search !== ''): ?>
      <a href="products.php" class="ml-2 text-[#388e1f] underline text-sm whitespace-nowrap">Clear</a>
    <?php endif; ?>
  </form>

  <!-- Product List Table -->
  <div class="mt-4 shadow-md rounded-xl overflow-x-auto bg-[#f3fbe9] border-2 border-[#6bc94f]">
    <table class="min-w-full text-sm text-left">
      <thead class="bg-[#6bc94f] text-white">
        <tr>
          <th class="py-3 px-4 font-semibold">#</th>
          <th class="py-3 px-4 font-semibold">Image</th>
          <th class="py-3 px-4 font-semibold">Name</th>
          <th class="py-3 px-4 font-semibold">SKU</th>
          <th class="py-3 px-4 font-semibold">Price</th>
          <th class="py-3 px-4 font-semibold">Category</th>
          <th class="py-3 px-4 font-semibold">Description</th>
        </tr>
      </thead>
      <tbody>
        <?php
        if ($products && $products->num_rows > 0) {
          $i = 1 + $offset;
          while ($row = $products->fetch_assoc()) {
            $img = isset($row['main_image']) && $row['main_image'] ? "<img src='../uploads/products/{$row['main_image']}' class='w-12 h-12 rounded'>" : '';
            echo "<tr class='border-b hover:bg-gray-100' style='border-color: #b6e7b0;'>";
            echo "<td class='py-2 px-4'>{$i}</td>";
            echo "<td class='py-2 px-4'>{$img}</td>";
            echo "<td class='py-2 px-4'>" . htmlspecialchars($row['name']) . "</td>";
            echo "<td class='py-2 px-4'>" . htmlspecialchars($row['sku']) . "</td>";
            echo "<td class='py-2 px-4'>₹" . htmlspecialchars($row['price']) . "</td>";
            echo "<td class='py-2 px-4'>" . htmlspecialchars($row['category']) . "</td>";
            echo "<td class='py-2 px-4'>" . htmlspecialchars($row['description']) . "</td>";
            echo "</tr>";
            $i++;
          }
        } else {
          echo "<tr><td colspan='7' class='text-center py-6 text-[#5e7d5a]'>No products found.</td></tr>";
        }
        ?>
      </tbody>
    </table>
  </div>

  <!-- Pagination Controls -->
  <?php if ($totalPages > 1): ?>
    <div class="flex justify-center mt-6">
      <nav class="inline-flex rounded-md shadow-sm" aria-label="Pagination">
        <?php for ($p = 1; $p <= $totalPages; $p++): ?>
          <a href="?page=<?= $p ?><?= $search ? '&search=' . urlencode($search) : '' ?>"
             class="px-4 py-2 border border-[#b6e7b0] <?= $p == $page ? 'bg-[#6bc94f] text-white' : 'bg-white text-[#388e1f]' ?> hover:bg-[#eafbe3] transition">
            <?= $p ?>
          </a>
        <?php endfor; ?>
      </nav>
    </div>
  <?php endif; ?>
</div>
</body>
</html>



bina koi line miss kiye modify code do
add update delete sare option hone chahiye, jo bhi kami lagta h tumko voh bhi puri kar do


<?php
session_start();
include '../includes/db.php';

// Pagination setup
$perPage = 10;
$page = isset($_GET['page']) && is_numeric($_GET['page']) && $_GET['page'] > 0 ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $perPage;

// Search
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$searchSql = '';
$searchParams = [];
if ($search !== '') {
    $searchSql = "WHERE name LIKE ? OR sku LIKE ? OR description LIKE ?";
    $like = '%' . $search . '%';
    $searchParams = [$like, $like, $like];
}

// Count total products for pagination (with search)
if ($searchSql) {
    $stmt = $conn->prepare("SELECT COUNT(*) as cnt FROM products $searchSql");
    $stmt->bind_param("sss", ...$searchParams);
    $stmt->execute();
    $res = $stmt->get_result();
    $totalRows = $res ? (int)$res->fetch_assoc()['cnt'] : 0;
    $stmt->close();
} else {
    $totalRes = $conn->query("SELECT COUNT(*) as cnt FROM products");
    $totalRows = $totalRes ? (int)$totalRes->fetch_assoc()['cnt'] : 0;
}
$totalPages = ceil($totalRows / $perPage);

// Fetch products for current page (with search)
if ($searchSql) {
    $stmt = $conn->prepare("SELECT * FROM products $searchSql ORDER BY id DESC LIMIT $perPage OFFSET $offset");
    $stmt->bind_param("sss", ...$searchParams);
    $stmt->execute();
    $products = $stmt->get_result();
} else {
    $products = $conn->query("SELECT * FROM products ORDER BY id DESC LIMIT $perPage OFFSET $offset");
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>All Products</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
</head>
<body>
<?php include 'includes/navbar.php'; ?>

<div class="max-w-7xl mx-auto px-4 py-8 lg:ml-64">
  <h1 class="text-2xl font-bold mb-6 text-[#388e1f]">All Products</h1>

  <!-- Search Form -->
  <form method="get" class="mb-6 flex flex-row gap-2 items-center justify-center max-w-full" style="max-width:480px;margin:auto;">
    <input
      type="text"
      name="search"
      value="<?= htmlspecialchars($search) ?>"
      placeholder="Search products…"
      class="flex-1 px-4 py-2 border border-[#6bc94f] rounded-l-full rounded-r-none focus:outline-none focus:ring-2 focus:ring-[#6bc94f] text-gray-700 bg-white"
      style="min-width:0;"
    />
    <button type="submit"
      class="px-5 py-2 bg-[#6bc94f] text-white font-semibold rounded-r-full rounded-l-none flex items-center justify-center hover:bg-[#5aad45] transition"
      style="height:42px;">
      <i class="fa fa-search mr-2"></i> Search
    </button>
    <?php if ($search !== ''): ?>
      <a href="products.php" class="ml-2 text-[#388e1f] underline text-sm whitespace-nowrap">Clear</a>
    <?php endif; ?>
  </form>

  <!-- Product List Table -->
  <div class="mt-4 shadow-md rounded-xl overflow-x-auto bg-[#f3fbe9] border-2 border-[#6bc94f]">
    <table class="min-w-full text-sm text-left">
      <thead class="bg-[#6bc94f] text-white">
        <tr>
          <th class="py-3 px-4 font-semibold">#</th>
          <th class="py-3 px-4 font-semibold">Image</th>
          <th class="py-3 px-4 font-semibold">Name</th>
          <th class="py-3 px-4 font-semibold">SKU</th>
          <th class="py-3 px-4 font-semibold">Price</th>
          <th class="py-3 px-4 font-semibold">Category</th>
          <th class="py-3 px-4 font-semibold">Description</th>
        </tr>
      </thead>
      <tbody>
        <?php
        if ($products && $products->num_rows > 0) {
          $i = 1 + $offset;
          while ($row = $products->fetch_assoc()) {
            $img = isset($row['main_image']) && $row['main_image'] ? "<img src='../uploads/products/{$row['main_image']}' class='w-12 h-12 rounded'>" : '';
            echo "<tr class='border-b hover:bg-gray-100' style='border-color: #b6e7b0;'>";
            echo "<td class='py-2 px-4'>{$i}</td>";
            echo "<td class='py-2 px-4'>{$img}</td>";
            echo "<td class='py-2 px-4'>" . htmlspecialchars($row['name']) . "</td>";
            echo "<td class='py-2 px-4'>" . htmlspecialchars($row['sku']) . "</td>";
            echo "<td class='py-2 px-4'>₹" . htmlspecialchars($row['price']) . "</td>";
            echo "<td class='py-2 px-4'>" . htmlspecialchars($row['category']) . "</td>";
            echo "<td class='py-2 px-4'>" . htmlspecialchars($row['description']) . "</td>";
            echo "</tr>";
            $i++;
          }
        } else {
          echo "<tr><td colspan='7' class='text-center py-6 text-[#5e7d5a]'>No products found.</td></tr>";
        }
        ?>
      </tbody>
    </table>
  </div>

  <!-- Pagination Controls -->
  <?php if ($totalPages > 1): ?>
    <div class="flex justify-center mt-6">
      <nav class="inline-flex rounded-md shadow-sm" aria-label="Pagination">
        <?php for ($p = 1; $p <= $totalPages; $p++): ?>
          <a href="?page=<?= $p ?><?= $search ? '&search=' . urlencode($search) : '' ?>"
             class="px-4 py-2 border border-[#b6e7b0] <?= $p == $page ? 'bg-[#6bc94f] text-white' : 'bg-white text-[#388e1f]' ?> hover:bg-[#eafbe3] transition">
            <?= $p ?>
          </a>
        <?php endfor; ?>
      </nav>
    </div>
  <?php endif; ?>
</div>
</body>
</html>
