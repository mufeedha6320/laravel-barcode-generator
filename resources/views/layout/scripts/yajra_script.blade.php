    {{-- Yajra --}}

    <script>
        $('#custom-pdf').on('click', async function () {
            const table = $('#products-table').DataTable();
            const exportData = table.buttons.exportData({
                columns: [0,1,2,4,5],
                stripHtml: false
            });

            const body = [];

            // Add headers
            body.push(exportData.header.map(h => ({ text: h, style: 'tableHeader' })));

            // Add rows
            for (let i = 0; i < exportData.body.length; i++) {
                const rowNode = table.row(i).node();
                const rowData = exportData.body[i];
                const row = rowData.map(cell => ({ text: cell }));

                // Convert image to base64
                const imgUrl = $(rowNode).find('td:eq(5) img').attr('src');
                if (imgUrl) {
                    try {
                        const dataUrl = await toDataURL(imgUrl);
                        row[4] = { image: dataUrl, height: 100, width: 70};
                    } catch (err) {
                        console.error("Image conversion failed", err);
                    }
                }

                body.push(row);
            }

            // Build the PDF doc definition
            const docDefinition = {
                content: [
                    { text: 'Product Export', style: 'header' },
                    {
                        table: {
                            headerRows: 1,
                            body: body
                        }
                    }
                ],
                styles: {
                    header: {
                        fontSize: 18,
                        bold: true,
                        margin: [0, 5, 0, 5]
                    },
                    tableHeader: {
                        bold: true,
                        fontSize: 12,
                        color: 'black'
                    }
                }
            };

            pdfMake.createPdf(docDefinition).open(); // Or use .download("products.pdf")
        });


        // customise buttons for datatable
        $(document).ready(function() {
            var table = $('#products-table').DataTable();

            // new $.fn.dataTable.Buttons(table, {
            //     buttons: ['excel','csv', 'pdf', 'print', 'reload']
            // });
            new $.fn.dataTable.Buttons(table, {
                buttons: [
                    'excel',
                    'csv',
                    {
                        extend: 'pdfHtml5',
                        text: 'PDF',
                        exportOptions: {
                            columns: [0,1,2,3,4] // exclude the image column
                        },
                    },
                    'print'
                ]
            });

            table.buttons(0, null).container().appendTo(
                $('#products-table_wrapper .col-md-6:eq(0)')
            );

            // Add custom CSS classes or inline styles
            $('#products-table_wrapper .dt-buttons button').each(function() {
                $(this).addClass('btn btn-sm me-2'); // Bootstrap 5 small button + margin-end
                $(this).css({
                    'margin-top': '5px',       // add margin-top
                    'background-color': '#28a745', // green background
                    'color': '#fff',            // white text
                    'border': 'none'            // optional: remove border
                });
            });
        });

        // ajax for datatable loading
        $(function () {
            $('#product-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: '{{ route('product.index') }}',
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                    { data: 'name', name: 'name' },
                    {
                        data: 'price',
                        name: 'price',
                        render: function(data) {
                            return '₹' + parseFloat(data).toFixed(2);
                        }
                    },
                    { data: 'description', name: 'description' },
                    { data: 'barcode', name: 'barcode' },
                    { data: 'barcode_img', name: 'barcode_img', orderable: false, searchable: false },
                    { data: 'action', name: 'action', orderable: false, searchable: false }
                ],

            });
        });

        // helper to export image in pdf
        function toDataURL(url) {
            return new Promise((resolve, reject) => {
                var xhr = new XMLHttpRequest();
                xhr.onload = function() {
                    var reader = new FileReader();
                    reader.onloadend = function() {
                        resolve(reader.result);
                    };
                    reader.onerror = reject;
                    reader.readAsDataURL(xhr.response);
                };
                xhr.onerror = reject;
                xhr.open('GET', url);
                xhr.responseType = 'blob';
                xhr.send();
            });
        }

    </script>
