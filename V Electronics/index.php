<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>V Electronics Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .editable { cursor: pointer; transition: background 0.3s; }
        .editable:hover { background-color: #f1f1f1; }
        .editable:focus { outline: 2px solid #0d6efd; background-color: white; }
    </style>
</head>
<body class="bg-dark text-light">

<div class="container mt-5">
    
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="text-warning">⚡ V Electronics Inventory</h2>
        <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addModal">
            + Add Component
        </button>
    </div>

    <div class="card shadow border-0">
        <div class="card-body">
            <div id="status_msg" class="alert alert-success d-none"></div>

            <table class="table table-hover align-middle" id="inventoryTable">
                <thead class="table-dark">
                    <tr>
                        <th>SKU</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Stock</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $stmt = $pdo->query("SELECT * FROM components ORDER BY id DESC");
                    while ($row = $stmt->fetch()) {
                        // We moved the row generation to a function so we can reuse it in JS
                        include 'row_template.php'; 
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade text-dark" id="addModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Add New Component</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <form id="addForm">
            <div class="mb-2"><input type="text" name="sku" class="form-control" placeholder="SKU (e.g. MTR-99)" required></div>
            <div class="mb-2"><input type="text" name="name" class="form-control" placeholder="Component Name" required></div>
            <div class="mb-2">
                <select name="category" class="form-select">
                    <option>Motors</option><option>Sensors</option><option>Controllers</option><option>Power</option>
                </select>
            </div>
            <div class="mb-2"><input type="number" step="0.01" name="price" class="form-control" placeholder="Price ($)" required></div>
            <div class="mb-2"><input type="number" name="stock" class="form-control" placeholder="Stock Qty" required></div>
            <button type="submit" class="btn btn-primary w-100">Save Item</button>
        </form>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

<script>
    $(document).ready(function(){
        
        // 1. HANDLE ADD FORM SUBMISSION
        $('#addForm').on('submit', function(e){
            e.preventDefault(); // Stop page reload

            $.ajax({
                url: "insert.php",
                method: "POST",
                data: $(this).serialize(),
                success: function(newId){
                    // Construct the new row HTML manually using the data from the form
                    // This is "optimistic UI" - we show it instantly
                    var newRow = `<tr>
                        <td class='editable' contenteditable='true' data-id='${newId}' data-col='sku'>${$('input[name="sku"]').val()}</td>
                        <td class='editable' contenteditable='true' data-id='${newId}' data-col='name'>${$('input[name="name"]').val()}</td>
                        <td><span class='badge bg-secondary'>${$('select[name="category"]').val()}</span></td>
                        <td class='editable text-success fw-bold' contenteditable='true' data-id='${newId}' data-col='price'>${$('input[name="price"]').val()}</td>
                        <td class='editable' contenteditable='true' data-id='${newId}' data-col='stock'>${$('input[name="stock"]').val()}</td>
                    </tr>`;
                    
                    // Add to top of table
                    $('tbody').prepend(newRow);
                    
                    // Close modal and reset form
                    $('#addModal').modal('hide');
                    $('#addForm')[0].reset();
                    $('#status_msg').text('Item Added Successfully!').removeClass('d-none').fadeIn().delay(2000).fadeOut();
                }
            });
        });

        // 2. HANDLE INLINE EDITING (Advanced Fix)
        // We use $(document).on(...) because normal click events don't work on 
        // items we just added dynamically via JS. This is "Event Delegation".
        $(document).on('blur', '.editable', function(){
            var id = $(this).data('id');
            var column = $(this).data('col');
            var value = $(this).text();

            $.ajax({
                url: "update.php",
                method: "POST",
                data: {id: id, column: column, value: value},
                success: function(response){
                    console.log("Saved");
                }
            });
        });
    });
</script>

</body>
</html>