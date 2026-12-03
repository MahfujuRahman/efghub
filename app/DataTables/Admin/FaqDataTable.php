<?php

namespace App\DataTables\Admin;

use App\Models\Faq;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class FaqDataTable extends DataTable
{
    /**
     * @param  QueryBuilder<Faq>  $query
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addIndexColumn()
            ->editColumn('category', fn (Faq $faq): string => $faq->category->label())
            ->addColumn('status', fn (Faq $faq): View => view('admin.cms.faq.partials.status', compact('faq')))
            ->addColumn('action', fn (Faq $faq): View => view('admin.cms.faq.partials.action', compact('faq')))
            ->rawColumns(['status', 'action'])
            ->setRowId('id');
    }

    /**
     * @return QueryBuilder<Faq>
     */
    public function query(Faq $model): QueryBuilder
    {
        return $model->newQuery()
            ->when(is_string(request('category')) ? request('category') : null, fn (QueryBuilder $query, string $category): QueryBuilder => $query->where('category', $category))
            ->when(is_string(request('status')) ? request('status') : null, fn (QueryBuilder $query, string $status): QueryBuilder => $query->where('status', $status));
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('faq-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->orderBy(3, 'asc')
            ->addTableClass('w-full text-sm text-left')
            ->parameters([
                'dom' => "<'dt-toolbar'<'dt-length'l><'dt-search'f>>".
                         "<'dt-scroll'tr>".
                         "<'dt-footer'<'dt-info'i><'dt-paging'p>>",
                'processing' => true,
                'serverSide' => true,
                'responsive' => true,
                'autoWidth' => false,
                'pagingType' => 'simple_numbers',
                'pageLength' => 10,
                'lengthMenu' => [[10, 25, 50, 100], [10, 25, 50, 100]],
                'language' => [
                    'search' => '',
                    'searchPlaceholder' => __('Search…'),
                    'lengthMenu' => '_MENU_',
                    'info' => __('Showing _START_–_END_ of _TOTAL_'),
                    'infoEmpty' => __('No entries'),
                    'infoFiltered' => __('(filtered from _MAX_)'),
                    'zeroRecords' => __('No matching records found'),
                    'emptyTable' => __('No FAQs yet'),
                    'paginate' => ['previous' => '‹', 'next' => '›'],
                ],
            ]);
    }

    /**
     * @return array<int, Column>
     */
    public function getColumns(): array
    {
        return [
            Column::computed('DT_RowIndex')->title('#')->width(50)->searchable(false)->orderable(false)->addClass('text-center'),
            Column::make('question')->title(__('Question')),
            Column::make('category')->title(__('Category')),
            Column::make('sort_order')->title(__('Order'))->searchable(false),
            Column::computed('status')->title(__('Status'))->searchable(false)->orderable(false),
            Column::computed('action')->title(__('Action'))->exportable(false)->printable(false)->width(120)->searchable(false)->orderable(false)->addClass('text-center'),
        ];
    }

    protected function filename(): string
    {
        return 'Faq_'.date('YmdHis');
    }
}
