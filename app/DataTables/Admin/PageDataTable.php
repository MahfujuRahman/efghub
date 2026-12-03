<?php

namespace App\DataTables\Admin;

use App\Models\Page;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class PageDataTable extends DataTable
{
    /**
     * @param  QueryBuilder<Page>  $query
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addIndexColumn()
            ->addColumn('status', fn (Page $page): View => view('admin.cms.page.partials.status', compact('page')))
            ->editColumn('updated_at', fn (Page $page): string => (string) $page->updated_at?->format('d M Y'))
            ->addColumn('action', fn (Page $page): View => view('admin.cms.page.partials.action', compact('page')))
            ->rawColumns(['status', 'action'])
            ->setRowId('id');
    }

    /**
     * @return QueryBuilder<Page>
     */
    public function query(Page $model): QueryBuilder
    {
        return $model->newQuery()
            ->when(is_string(request('status')) ? request('status') : null, fn (QueryBuilder $query, string $status): QueryBuilder => $query->where('status', $status));
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('page-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->orderBy(4, 'desc')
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
                    'emptyTable' => __('No pages yet'),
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
            Column::make('title')->title(__('Title')),
            Column::make('slug')->title(__('Slug')),
            Column::computed('status')->title(__('Status'))->searchable(false)->orderable(false),
            Column::make('updated_at')->title(__('Updated')),
            Column::computed('action')->title(__('Action'))->exportable(false)->printable(false)->width(120)->searchable(false)->orderable(false)->addClass('text-center'),
        ];
    }

    protected function filename(): string
    {
        return 'Page_'.date('YmdHis');
    }
}
