{{-- ADD PRODUCT --}}
    <script>
        $(document).ready(function () {
            $('#product-form').on('submit', function (e) {
                e.preventDefault();

                $.ajax({
                    url: "{{ route('product.store') }}",
                    method: "POST",
                    data: $(this).serialize(),
                    success: function (response) {
                        // Show success alert
                        $('#success-alert').text('Product added successfully!').removeClass('d-none');

                        // Close the modal
                        var addModal = bootstrap.Modal.getInstance(document.getElementById('addProductModal'));
                        addModal.hide();

                        // Clear the form
                        $('#product-form')[0].reset();

                        location.reload();
                        // let newIndex = $('#product-list tr').length + 1;

                        // Add new product to the list
                        // $('#product-list').prepend(`

                        //     <tr>
                        //         <td>${newIndex}</td>
                        //         <td>${response.name}</td>
                        //         <td>₹${parseFloat(response.price).toFixed(2)}</td>
                        //         <td>${response.description ?? ''}</td>
                        //         <td>${response.barcode}</td>
                        //         <td>${response.barcode_img}</td>
                        //         <td>
                        //             <button class="btn btn-sm btn-warning edit-btn m-1"
                        //                 data-id="${response.id}"
                        //                 data-name="${response.name}"
                        //                 data-price="${response.price}"
                        //                 data-description="${response.description ?? ''}"
                        //                 data-prefix="${response.prefix}">
                        //                 <i class="bi bi-pencil-square"></i>
                        //             </button>
                        //             <button class="btn btn-sm btn-danger delete-btn m-1" data-id="${response.id}">
                        //                 <i class="bi bi-trash"></i>
                        //             </button>
                        //         </td>
                        //     </tr>
                        // `);
                    },
                    error: function (xhr) {
                        alert('Error adding product. Please check your input.');
                    }
                });
            });
        });
    </script>
{{-- EDIT PRODUCT--}}
    <script>
        $(document).ready(function () {
            // Open Edit Modal
            $(document).on('click', '.edit-btn', function () {
                let id = $(this).data('id');
                let name = $(this).data('name');
                let price = $(this).data('price');
                let description = $(this).data('description');

                $('#edit-id').val(id);
                $('#edit-name').val(name);
                $('#edit-price').val(price);
                $('#edit-description').val(description);

                var editModal = new bootstrap.Modal(document.getElementById('editProductModal'));
                editModal.show();
            });

            // Submit Edit Form
            $('#edit-product-form').on('submit', function (e) {
                e.preventDefault();
                let id = $('#edit-id').val();

                $.ajax({
                    url: "/product/" + id, // RESTful route
                    method: "PUT",
                    data: $(this).serialize(),
                    success: function (response) {
                        $('#success-alert').text('Product updated successfully!').removeClass('d-none');

                        // Close modal
                        var editModal = bootstrap.Modal.getInstance(document.getElementById('editProductModal'));
                        editModal.hide();

                        // Update row in table (find by product id)
                        let row = $('#product-list').find(`button[data-id='${id}']`).closest('tr');
                        row.find('td:nth-child(2)').text(response.name);
                        row.find('td:nth-child(3)').text('₹' + parseFloat(response.price).toFixed(2));
                        row.find('td:nth-child(4)').text(response.description ?? '');
                        row.find('td:nth-child(5)').text(response.barcode);
                        row.find('td:nth-child(6)').html(response.barcode_img);
                    },
                    error: function () {
                        alert('Error updating product.');
                    }
                });
            });
        });
    </script>
{{-- DELETE PRODUCT--}}
    <script>
        $(document).ready(function () {
            // Open Delete Modal
            $(document).on('click', '.delete-btn', function () {
                let id = $(this).data('id');
                let row = $(this).closest('tr');
                let name = row.find('td:nth-child(2)').text();

                $('#delete-id').val(id);
                $('#delete-product-name').text(name);

                var deleteModal = new bootstrap.Modal(document.getElementById('deleteProductModal'));
                deleteModal.show();
            });

            // Submit Delete Form
            $('#delete-product-form').on('submit', function (e) {
                e.preventDefault();
                let id = $('#delete-id').val();

                $.ajax({
                    url: "/product/" + id,
                    method: "DELETE",
                    data: $(this).serialize(),
                    success: function () {
                        $('#success-alert').text('Product deleted successfully!').removeClass('d-none');

                        // Remove row from table
                        $('#product-list').find(`button[data-id='${id}']`).closest('tr').remove();

                        // Close modal
                        var deleteModal = bootstrap.Modal.getInstance(document.getElementById('deleteProductModal'));
                        deleteModal.hide();
                    },
                    error: function () {
                        alert('Error deleting product.');
                    }
                });
            });
        });
    </script>
