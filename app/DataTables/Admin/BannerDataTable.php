<?php

namespace App\DataTables\Admin;

use App\Models\Banner;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class BannerDataTable extends DataTable
{
    /**
     * @param  QueryBuilder<Banner>  $query
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addIndexColumn()
            ->editColumn('position', fn (Banner $banner): string => $banner->position->label())
            ->editColumn('segment', fn (Banner $banner): string => $banner->segment->label())
            ->addColumn('status', fn (Banner $banner): View => view('admin.cms.banner.partials.status', compact('banner')))
            ->addColumn('action', fn (Banner $banner): View => view('admin.cms.banner.partials.action', compact('banner')))
            ->rawColumns(['status', 'action'])
            ->setRowId('id');
    }

    /**
     * @return QueryBuilder<Banner>
     */
    public function query(Banner $model): QueryBuilder
    {
        return $model->newQuery()
            ->when(is_string(request('position')) ? request('position') : null, fn (QueryBuilder $query, string $position): QueryBuilder => $query->where('position', $position))
            ->when(is_string(request('segment')) ? request('segment') : null, fn (QueryBuilder $query, string $segment): QueryBuilder => $query->where('segment', $segment))
            ->when(is_string(request('status')) ? request('status') : null, fn (QueryBuilder $query, string $status): QueryBuilder => $query->where('status', $status));
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('banner-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->orderBy(4, 'asc')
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
                    'emptyTable' => __('No banners yet'),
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
            Column::make('position')->title(__('Position')),
            Column::make('segment')->title(__('Segment')),
            Column::make('sort_order')->title(__('Order'))->searchable(false),
            Column::computed('status')->title(__('Status'))->searchable(false)->orderable(false),
            Column::computed('action')->title(__('Action'))->exportable(false)->printable(false)->width(120)->searchable(false)->orderable(false)->addClass('text-center'),
        ];
    }

    protected function filename(): string
    {
        return 'Banner_'.date('YmdHis');
    }
}
