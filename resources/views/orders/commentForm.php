<html>
  <head>
    <link rel="stylesheet" type="text/css" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css" />
  </head>
  <body>
    <div class="container">
      <h1>Form Komentar Order</h1>

      <?php if ($status) { ?>
        <div class="alert alert-<?php echo $status; ?>">
          <?php echo htmlspecialchars($message); ?>
          <?php foreach ($errors as $field => $list) { ?>
            <br><?php echo htmlspecialchars($field . ': ' . implode(', ', $list)); ?>
          <?php } ?>
        </div>
      <?php } ?>

      <form method="POST" action="/orders/comment-form">
        <div class="form-group">
          <label>Order</label>
          <select name="order_id" class="form-control">
            <?php foreach ($orders as $order) { ?>
              <option value="<?php echo $order['id']; ?>"
                <?php echo (($old['order_id'] ?? '') == $order['id']) ? 'selected' : ''; ?>>
                #<?php echo $order['id']; ?> - <?php echo htmlspecialchars($order['customer_name'] . ' (' . $order['product_name'] . ')'); ?>
              </option>
            <?php } ?>
          </select>
        </div>
        <div class="form-group">
          <label>Nama</label>
          <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($old['name'] ?? ''); ?>">
        </div>
        <div class="form-group">
          <label>Komentar</label>
          <textarea name="comment" rows="3" class="form-control"><?php echo htmlspecialchars($old['comment'] ?? ''); ?></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Kirim</button>
      </form>
    </div>
  </body>
</html>