<?php

namespace App\DataTables;

use App\Models\Product;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Picqer\Barcode\BarcodeGeneratorPNG;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Html\Editor\Editor;
use Yajra\DataTables\Html\Editor\Fields;
use Yajra\DataTables\Services\DataTable;
use Picqer\Barcode\Types\TypeCode128;

class ProductsDataTable extends DataTable
{
    public function dataTable($query)
    {
        return datatables()
            ->eloquent($query)
            ->addColumn('barcode_img', function($product) {
                    if (request()->has('action') && request('action') === 'print') {
            return $product->barcode;
        }

        return '<img src="' . asset('storage/' . $product->barcode_img) . '" height="40%">';
            })
            ->addColumn('action', function ($product) {
                return '
                    <button class="btn btn-sm btn-warning edit-btn"
                        data-id="'.$product->id.'"
                        data-name="'.e($product->name).'"
                        data-price="'.e($product->price).'"
                        data-description="'.e($product->description).'"

                        >
                        <i class="bi bi-pencil-square"></i>
                    </button>
                    <button class="btn btn-sm btn-danger delete-btn" data-id="'.$product->id.'">
                        <i class="bi bi-trash"></i>
                    </button>
                ';
            })
            ->rawColumns(['barcode_img', 'action']);
    }


    /**
     * Get the query source of dataTable.
     *
     * @return QueryBuilder<Product>
     */
    public function query(Product $model): QueryBuilder
    {
        // return $model->newQuery();
        return $model->newQuery()->select([
            'id', 'name', 'price', 'description', 'barcode', 'barcode_img'
        ]);
    }

    /**
     * Optional method if you want to use the html builder.
     */
    // public function html()
    // {
    //     return $this->builder()
    //         ->setTableId('products-table')
    //         ->columns($this->getColumns())
    //         ->minifiedAjax()
    //         ->dom('Bfrtip')   // Buttons, filter, table, pagination
    //         ->orderBy(0)      // default sort by first column
    //         ->parameters([
    //             'buttons' => [
    //                 'excel', 'csv', 'pdf', 'print', 'reload'
    //             ],
    //             'searching' => true,
    //             'paging' => true,
    //             'info' => true,
    //         ]);
    // }
    public function html()
    {
        return $this->builder()
            ->setTableId('products-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->orderBy(0)
            ->layout([
                'topStart' => 'length', // Show entries dropdown
                'topEnd' => 'search',
                'bottomStart' => 'info',
                'bottomEnd' => 'paging',
            ])
            ->parameters([
                'pagingType' => 'full_numbers', // options: simple, simple_numbers, full, full_numbers
                'language' => [
                    'paginate' => [
                        'previous' => '&laquo;',
                        'next'     => '&raquo;',
                    ]
                ],
                'searching' => true,
                // 'dom' => 'Bfrtip',
            ]);
    }



    /**
     * Get the dataTable columns definition.
     */
    protected function getColumns()
    {
        return [
            Column::make('id')->title('#'),
            Column::make('name'),
            Column::make('price'),
            Column::make('description'),
            Column::make('barcode'),
            Column::computed('barcode_img')
                    ->title('Barcode Image')
                    ->orderable(false)
                    ->searchable(false)
                    ->printable(true)
                    ->exportable(true),
            Column::computed('action')
                    ->exportable(false)
                    ->printable(true)
                    ->width(120)
                    ->addClass('text-center'),
        ];
    }

    /**
     * Get the filename for export.
     */
    protected function filename(): string
    {
        return 'Products_' . date('YmdHis');
    }
}
