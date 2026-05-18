<?php

namespace App\DataTables;

use App\Models\Task;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class TasksDataTable extends DataTable
{
    /**
     * Build the DataTable class.
     *
     * @param  QueryBuilder<Task>  $query  Results from query() method.
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addColumn('action', function ($task) {
                return $this->buttons($task->id, $task);
            })
            ->addColumn('assigned_user_id', function ($task) {
                return $task->assignedUser->name ?? '-';
            })
            ->setRowId('id');
    }

    /**
     * Get the query source of dataTable.
     *
     * @return QueryBuilder<Task>
     */
    public function query(Task $model): QueryBuilder
    {
        return $model->newQuery()->with('assignedUser');
    }

    /**
     * Optional method if you want to use the html builder.
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('tasks-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->orderBy(1)
            ->selectStyleSingle()
            ->addTableClass('min-w-full divide-y divide-gray-200 dark:divide-gray-700')
            ->parameters([
                'dom' => '<"flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-4"lfB>rt<"flex flex-col md:flex-row md:items-center md:justify-between gap-4 mt-4"ip>',

                'language' => [
                    'search' => '',
                    'searchPlaceholder' => 'Search tasks...',
                ],

                'initComplete' => "function () {
                // Search Input
                $('.dataTables_filter input')
                    .addClass('border border-gray-300 dark:border-gray-600 rounded-lg px-3 py-2 bg-white dark:bg-gray-800 text-sm text-gray-700 dark:text-gray-200 focus:ring-2 focus:ring-blue-500 focus:outline-none');

                // Length Dropdown
                $('.dataTables_length select')
                    .addClass('border border-gray-300 dark:border-gray-600 rounded-lg px-3 py-2 bg-white dark:bg-gray-800 text-sm text-gray-700 dark:text-gray-200');

                // Pagination
                $('.dataTables_paginate')
                    .addClass('flex items-center gap-2');

                $('.paginate_button')
                    .addClass('px-3 py-1 border rounded bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700');

                $('.paginate_button.current')
                    .addClass('bg-blue-500 text-white');
            }",
            ])
            ->buttons([
                Button::make('excel')
                    ->addClass('bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg'),

                Button::make('csv')
                    ->addClass('bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-lg'),

                Button::make('pdf')
                    ->addClass('bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg'),

                Button::make('print')
                    ->addClass('bg-indigo-500 hover:bg-indigo-600 text-white px-4 py-2 rounded-lg'),

                Button::make('reset')
                    ->addClass('bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg'),

                Button::make('reload')
                    ->addClass('bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg'),
            ]);
    }

    /**
     * Get the dataTable columns definition.
     */
    public function getColumns(): array
    {
        return [
            Column::computed('action')
                ->exportable(false)
                ->printable(false)
                ->width(60)
                ->addClass('text-center'),
            Column::make('id'),
            Column::make('title'),
            Column::make('description'),
            Column::make('status'),
            Column::make('assigned_user_id'),
        ];
    }

    /**
     * Get the filename for export.
     */
    protected function filename(): string
    {
        return 'Tasks_'.date('YmdHis');
    }

    public function buttons($id, $task)
    {
        $base = 'inline-flex items-center px-3 py-2 rounded-lg text-sm font-medium mr-2';

        $editButton = "<a href='".route('task.edit', $id)."' class='$base bg-blue-500 hover:bg-blue-600 text-white'>Edit</a>";

        $deleteButton = "<a href='".route('task.destroy', $id)."' class='$base bg-blue-500 hover:bg-blue-600 text-white'>Delete</a>";

        $changeUser = "<a href='".route('task.change-user', $id)."' class='$base bg-blue-500 hover:bg-blue-600 text-white'>Change User</a>";

        $changeStatus = "<a href='".route('task.change-status', $id)."' class='$base bg-blue-500 hover:bg-blue-600 text-white'>
            Status ({$task->status})
        </a>";

        return $editButton.$deleteButton.$changeUser.$changeStatus;
    }
}
