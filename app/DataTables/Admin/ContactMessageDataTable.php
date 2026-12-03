<?php

namespace App\DataTables\Admin;

use App\Models\ContactMessage;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class ContactMessageDataTable extends DataTable
{
    /**
     * @param  QueryBuilder<ContactMessage>  $query
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addIndexColumn()
            ->editColumn('created_at', fn (ContactMessage $contactMessage): string => (string) $contactMessage->created_at?->format('d M Y H:i'))
            ->addColumn('status', fn (ContactMessage $contactMessage): View => view('admin.cms.contact-message.partials.status', compact('contactMessage')))
            ->addColumn('action', fn (ContactMessage $contactMessage): View => view('admin.cms.contact-message.partials.action', compact('contactMessage')))
            ->rawColumns(['status', 'action'])
            ->setRowId('id');
    }

    /**
     * @return QueryBuilder<ContactMessage>
     */
    public function query(ContactMessage $model): QueryBuilder
    {
        return $model->newQuery()
            ->when(request('handled') === 'handled', fn (QueryBuilder $query): QueryBuilder => $query->whereNotNull('handled_at'))
            ->when(request('handled') === 'open', fn (QueryBuilder $query): QueryBuilder => $query->whereNull('handled_at'));
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('contact-message-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->orderBy(5, 'desc')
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
                    'emptyTable' => __('No messages yet'),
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
            Column::make('name')->title(__('Name')),
            Column::make('email')->title(__('Email')),
            Column::make('subject')->title(__('Subject')),
            Column::computed('status')->title(__('Status'))->searchable(false)->orderable(false),
            Column::make('created_at')->title(__('Received'))->searchable(false),
            Column::computed('action')->title(__('Action'))->exportable(false)->printable(false)->width(80)->searchable(false)->orderable(false)->addClass('text-center'),
        ];
    }

    protected function filename(): string
    {
        return 'ContactMessage_'.date('YmdHis');
    }
}
