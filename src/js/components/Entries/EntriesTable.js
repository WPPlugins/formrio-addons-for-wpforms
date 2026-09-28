import DataTable from 'react-data-table-component';

const { useCallback, useMemo } = React;

export default function EntriesTable({
    rows,
    fields,
    totalRows,
    perPage,
    currentPage,
    onChangePage,
    onChangeRowsPerPage,
    onSort,
    onSelectionChange,
    clearSelectionToggle,
    onRowClick,
    onDeleteEntry,
    isLoading,
    hasActiveFilters,
    onClearFilters,
}) {

    const getFieldValue = (row, fieldId) => {
        const cell = row.form_data && row.form_data[fieldId];

        if (!cell) {
            return '';
        }

        if (Array.isArray(cell.value)) {
            return cell.value.join(', ');
        }

        return cell.value;
    };

    const columns = useMemo(() => [
        {
            name: wp.i18n.__('Status', 'formrio-addons-for-wpforms'),
            width: '120px',
            cell: row => (
                <span className={`fawpf-badge ${1 === row.status ? 'badge-type' : 'badge-pro'}`}>
                    {1 === row.status ? wp.i18n.__('Read', 'formrio-addons-for-wpforms') : wp.i18n.__('Unread', 'formrio-addons-for-wpforms')}
                </span>
            ),
        },
        ...fields.slice(0, 4).map(field => ({
            name: field.label,
            selector: row => getFieldValue(row, field.id),
            sortable: false,
            wrap: true,
        })),
        {
            name: wp.i18n.__('Date', 'formrio-addons-for-wpforms'),
            selector: row => row.created_at,
            sortable: true,
            sortField: 'created_at',
            width: '160px',
        },
        {
            name: '',
            width: '90px',
            right: true,
            cell: row => (
                <span className="fawpf-entry-row-actions">
                    <button
                        type="button"
                        className="fawpf-entry-row-action"
                        title={wp.i18n.__('View details', 'formrio-addons-for-wpforms')}
                        aria-label={wp.i18n.__('View details', 'formrio-addons-for-wpforms')}
                        onClick={e => { e.stopPropagation(); onRowClick(row); }}
                    >
                        <i className="dashicons dashicons-visibility"></i>
                    </button>

                    <button
                        type="button"
                        className="fawpf-entry-row-action is-danger"
                        title={wp.i18n.__('Delete entry', 'formrio-addons-for-wpforms')}
                        aria-label={wp.i18n.__('Delete entry', 'formrio-addons-for-wpforms')}
                        onClick={e => { e.stopPropagation(); onDeleteEntry(row.id); }}
                    >
                        <i className="dashicons dashicons-trash"></i>
                    </button>
                </span>
            ),
        },
        // eslint-disable-next-line react-hooks/exhaustive-deps
    ], [fields]);

    const handleSelectedRowsChange = useCallback(
        ({ selectedRows }) => onSelectionChange(selectedRows.map(row => row.id)),
        [onSelectionChange]
    );

    return (
        <div className="fawpf-entries-table">
            <DataTable
                columns={columns}
                data={rows}
                progressPending={isLoading}
                pagination
                paginationServer
                paginationTotalRows={totalRows}
                paginationPerPage={perPage}
                paginationDefaultPage={currentPage}
                onChangePage={onChangePage}
                onChangeRowsPerPage={onChangeRowsPerPage}
                sortServer
                onSort={onSort}
                selectableRows
                selectableRowsHighlight
                clearSelectedRows={clearSelectionToggle}
                onSelectedRowsChange={handleSelectedRowsChange}
                onRowClicked={onRowClick}
                pointerOnHover
                highlightOnHover
                noDataComponent={
                    <div className="fawpf-entries-no-results">
                        <span className="no-results-icon">
                            <i className={`dashicons ${hasActiveFilters ? 'dashicons-search' : 'dashicons-email-alt'}`}></i>
                        </span>

                        <h3>
                            {hasActiveFilters
                                ? wp.i18n.__('No matching entries', 'formrio-addons-for-wpforms')
                                : wp.i18n.__('No submissions yet', 'formrio-addons-for-wpforms')}
                        </h3>

                        <p>
                            {hasActiveFilters
                                ? wp.i18n.__('Try adjusting or clearing your search and filters.', 'formrio-addons-for-wpforms')
                                : wp.i18n.__('Submissions to this form will appear here as soon as someone fills it out.', 'formrio-addons-for-wpforms')}
                        </p>

                        {hasActiveFilters &&
                            <button type="button" className="fawpf-btn-ghost" onClick={onClearFilters}>
                                {wp.i18n.__('Clear Filters', 'formrio-addons-for-wpforms')}
                            </button>
                        }
                    </div>
                }
            />
        </div>
    );
}
