<html>
  <head>
    <link rel="stylesheet" type="text/css" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css" />
  </head>
  <body>
    <div class="container">
      <h1>Hasil POST Komentar</h1>
      <p><?php echo htmlspecialchars($message); ?></p>
      <?php if (!empty($errors)) { ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars(json_encode($errors)); ?></div>
      <?php } ?>
      <table class="table table-striped">
        <tbody>
          <?php foreach (['id' => 'ID', 'order_id' => 'Order ID', 'name' => 'Name', 'comment' => 'Comment', 'created_at' => 'Created At', 'updated_at' => 'Updated At'] as $key => $label) { ?>
          <tr>
            <td><?php echo $label; ?></td>
            <td><?php echo htmlspecialchars($result[$key] ?? '-'); ?></td>
          </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  </body>
</html>