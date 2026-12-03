<?php

namespace App\DataTables\Admin;

use App\Models\SeoMeta;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class SeoMetaDataTable extends DataTable
{
    /**
     * @param  QueryBuilder<SeoMeta>  $query
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addIndexColumn()
            ->editColumn('updated_at', fn (SeoMeta $seoMeta): string => (string) $seoMeta->updated_at?->format('d M Y'))
            ->addColumn('action', fn (SeoMeta $seoMeta): View => view('admin.cms.seo-meta.partials.action', compact('seoMeta')))
            ->rawColumns(['action'])
            ->setRowId('id');
    }

    /**
     * @return QueryBuilder<SeoMeta>
     */
    public function query(SeoMeta $model): QueryBuilder
    {
        return $model->newQuery();
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('seo-meta-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->orderBy(1, 'asc')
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
                'pageLength' => 25,
                'lengthMenu' => [[10, 25, 50, 100], [10, 25, 50, 100]],
                'language' => [
                    'search' => '',
                    'searchPlaceholder' => __('Search…'),
                    'lengthMenu' => '_MENU_',
                    'info' => __('Showing _START_–_END_ of _TOTAL_'),
                    'infoEmpty' => __('No entries'),
                    'infoFiltered' => __('(filtered from _MAX_)'),
                    'zeroRecords' => __('No matching records found'),
                    'emptyTable' => __('No SEO meta yet'),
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
            Column::make('page_key')->title(__('Page key')),
            Column::make('meta_title')->title(__('Title')),
            Column::make('updated_at')->title(__('Updated')),
            Column::computed('action')->title(__('Action'))->exportable(false)->printable(false)->width(120)->searchable(false)->orderable(false)->addClass('text-center'),
        ];
    }

    protected function filename(): string
    {
        return 'SeoMeta_'.date('YmdHis');
    }
}
