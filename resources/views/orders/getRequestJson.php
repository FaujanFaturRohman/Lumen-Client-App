<html>
  <head>
    <link rel="stylesheet" type="text/css" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css" />
  </head>
  <body>
    <div class="container">
      <h1>List Order</h1>
      <p><?php echo htmlspecialchars($message); ?></p>
      <table class="table table-striped">
        <thead class="thead-dark">
          <tr>
            <th>ID</th>
            <th>User ID</th>
            <th>Customer</th>
            <th>Product</th>
            <th>Qty</th>
            <th>Total Price</th>
            <th>Status</th>
            <th>Order Date</th>
          </tr>
        </thead>
        <tbody>
          <?php
          foreach ($results as $result) {
              echo "<tr>";
              echo "<td>" . htmlspecialchars($result['id']) . "</td>";
              echo "<td>" . htmlspecialchars($result['user_id']) . "</td>";
              echo "<td>" . htmlspecialchars($result['customer_name']) . "</td>";
              echo "<td>" . htmlspecialchars($result['product_name']) . "</td>";
              echo "<td>" . htmlspecialchars($result['quantity']) . "</td>";
              echo "<td>" . htmlspecialchars($result['total_price']) . "</td>";
              echo "<td>" . htmlspecialchars($result['status']) . "</td>";
              echo "<td>" . htmlspecialchars($result['order_date']) . "</td>";
              echo "</tr>";
          }
          ?>
        </tbody>
      </table>
    </div>
  </body>
</html>