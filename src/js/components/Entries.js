import FormSelector from './Entries/FormSelector';
import Toolbar from './Entries/Toolbar';
import Chart from './Entries/Chart';
import EntriesTable from './Entries/EntriesTable';
import EntryDetail from './Entries/EntryDetail';

import { formatDate, showNotification, useMounted } from '../includes/functions';

const { useState, useEffect, useCallback, useRef } = React;

const PER_PAGE = 10;

export default function Entries() {

    const [forms, setForms] = useState([]);
    const [formsLoading, setFormsLoading] = useState(true);
    const [activeFormId, setActiveFormId] = useState(0);

    const [rows, setRows] = useState([]);
    const [fields, setFields] = useState([]);
    const [totalRows, setTotalRows] = useState(0);
    const [isLoading, setIsLoading] = useState(false);

    const [page, setPage] = useState(1);
    const [search, setSearch] = useState('');
    const [status, setStatus] = useState('all');
    const [orderby, setOrderby] = useState('created_at');
    const [order, setOrder] = useState('desc');

    const [dateRange, setDateRange] = useState([{ startDate: null, endDate: null, key: 'selection' }]);

    const [selectedIds, setSelectedIds] = useState([]);
    const [clearSelectionToggle, setClearSelectionToggle] = useState(false);
    const [activeEntry, setActiveEntry] = useState(null);
    const [detailOpen, setDetailOpen] = useState(false);
    const [detailLoading, setDetailLoading] = useState(false);
    const [stats, setStats] = useState([]);

    // react-data-table-component's selection must stay uncontrolled — combining
    // its `selectableRowSelected` prop with `onSelectedRowsChange` creates an
    // infinite feedback loop (its internal effect re-fires every time the
    // selection changes, which re-triggers onSelectedRowsChange, forever).
    // Instead we only read selection via onSelectedRowsChange, and reset it by
    // flipping this toggle, which the library's own `clearSelectedRows` prop watches.
    const clearSelection = () => {
        setSelectedIds([]);
        setClearSelectionToggle(prev => !prev);
    };

    const isMounted = useMounted();
    const searchDebounce = useRef(null);

    // Fetch the forms list (with counts) once.
    const fetchForms = useCallback(() => {
        setFormsLoading(true);

        wp.ajax.post('fawpf_entries_forms', { nonce: fawpf.nonce })
            .done(list => {
                setForms(list);

                if (!activeFormId && list.length) {
                    setActiveFormId(list[0].id);
                }
            })
            .fail(error => console.log(error))
            .always(() => setFormsLoading(false));
        // eslint-disable-next-line react-hooks/exhaustive-deps
    }, []);

    useEffect(() => {
        fetchForms();
    }, [fetchForms]);

    // Fetch entries whenever the form/filters/page/sort change.
    const fetchEntries = useCallback(() => {
        if (!activeFormId) {
            setRows([]);
            setTotalRows(0);
            setFields([]);
            return;
        }

        setIsLoading(true);

        const requestData = {
            nonce: fawpf.nonce,
            form_id: activeFormId,
            status,
            search,
            page,
            per_page: PER_PAGE,
            orderby,
            order,
        };

        if (dateRange[0].startDate && dateRange[0].endDate) {
            requestData.date_from = formatDate(dateRange[0].startDate);
            requestData.date_to = formatDate(dateRange[0].endDate);
        }

        wp.ajax.post('fawpf_entries_list', requestData)
            .done(response => {
                setRows(response.rows);
                setTotalRows(response.total);
                setFields(response.fields);
            })
            .fail(error => console.log(error))
            .always(() => setIsLoading(false));
    }, [activeFormId, status, search, page, orderby, order, dateRange]);

    useEffect(() => {
        if (!isMounted) return;

        fetchEntries();
    }, [activeFormId, status, page, orderby, order, dateRange]);

    // Debounce search.
    useEffect(() => {
        if (!isMounted) return;

        clearTimeout(searchDebounce.current);
        searchDebounce.current = setTimeout(() => {
            setPage(1);
            fetchEntries();
        }, 400);

        return () => clearTimeout(searchDebounce.current);
        // eslint-disable-next-line react-hooks/exhaustive-deps
    }, [search]);

    // Fetch chart stats whenever the active form changes.
    useEffect(() => {
        if (!activeFormId) {
            setStats([]);
            return;
        }

        wp.ajax.post('fawpf_entries_stats', { nonce: fawpf.nonce, form_id: activeFormId })
            .done(response => setStats(response))
            .fail(error => console.log(error));
    }, [activeFormId]);

    const handleSelectForm = id => {
        setActiveFormId(id);
        setPage(1);
        setSearch('');
        setStatus('all');
        clearSelection();
        setDateRange([{ startDate: null, endDate: null, key: 'selection' }]);
    };

    const handleRowClick = row => {
        // Open the panel immediately with a loading state — don't wait for
        // the fetch before giving the click any visible feedback. Clear the
        // previous entry so its content doesn't flash while the new one loads.
        setDetailOpen(true);
        setDetailLoading(true);
        setActiveEntry(null);

        wp.ajax.post('fawpf_entries_get', { nonce: fawpf.nonce, id: row.id })
            .done(response => {
                setActiveEntry(response.entry);
                setFields(response.fields);

                // Reflect the read status locally without a full refetch.
                setRows(prev => prev.map(r => (r.id === row.id ? { ...r, status: 1 } : r)));
                setForms(prev => prev.map(f => (
                    f.id === activeFormId && row.status === 0
                        ? { ...f, unread: Math.max(0, f.unread - 1) }
                        : f
                )));
            })
            .fail(error => console.log(error))
            .always(() => setDetailLoading(false));
    };

    const handleCloseDetail = () => {
        setDetailOpen(false);
        setActiveEntry(null);
    };

    const bulkUpdateStatus = (ids, newStatus) => {
        wp.ajax.post('fawpf_entries_update_status', { nonce: fawpf.nonce, ids, status: newStatus })
            .done(() => {
                showNotification(wp.i18n.__('Updated successfully.', 'formrio-addons-for-wpforms'));
                clearSelection();
                fetchEntries();
                fetchForms();
            })
            .fail(error => console.log(error));
    };

    const bulkDelete = ids => {
        Swal.fire({
            title: wp.i18n.__('Are you sure?', 'formrio-addons-for-wpforms'),
            text: wp.i18n.sprintf(wp.i18n.__('This will permanently delete %d entries.', 'formrio-addons-for-wpforms'), ids.length),
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: wp.i18n.__('Delete', 'formrio-addons-for-wpforms'),
            reverseButtons: true,
            customClass: {
                container: 'fawpf-swal-container'
            }
        }).then(result => {
            if (!result.value) return;

            wp.ajax.post('fawpf_entries_delete', { nonce: fawpf.nonce, ids })
                .done(() => {
                    showNotification(wp.i18n.__('Deleted successfully.', 'formrio-addons-for-wpforms'));
                    clearSelection();
                    setDetailOpen(false);
                    setActiveEntry(null);
                    fetchEntries();
                    fetchForms();
                })
                .fail(error => console.log(error));
        });
    };

    const handleDeleteEntry = id => {
        bulkDelete([id]);
    };

    const hasActiveFilters = '' !== search || 'all' !== status || !!(dateRange[0].startDate && dateRange[0].endDate);
    const hasSubmissions = stats.some(item => item.total > 0);

    const clearFilters = () => {
        setSearch('');
        setStatus('all');
        setDateRange([{ startDate: null, endDate: null, key: 'selection' }]);
        setPage(1);
    };

    const exportUrl = activeFormId
        ? `${fawpf.adminUrl}admin.php?page=fawpf-entries&fawpf_export=1&nonce=${fawpf.nonce}&form_id=${activeFormId}&status=${status}&search=${encodeURIComponent(search)}`
        + (dateRange[0].startDate && dateRange[0].endDate
            ? `&date_from=${formatDate(dateRange[0].startDate)}&date_to=${formatDate(dateRange[0].endDate)}`
            : '')
        : '#';

    return (
        <>
            <div className="fawpf-dashboard-header fawpf-dashboard-header--entries">
                <div className="header-logo header-logo-icon">
                    <span className="header-icon">
                        <i className="dashicons dashicons-database-view"></i>
                    </span>
                    <span>{wp.i18n.__('Database Entries', 'formrio-addons-for-wpforms')}</span>
                </div>
            </div>

            <main className="fawpf-dashboard-main">
                <div className="fawpf-dashboard-content content-entries">

                    <div className="content-heading fawpf-entries-heading">
                        <div className="heading-text">
                            <h2>{wp.i18n.__('Entries', 'formrio-addons-for-wpforms')}</h2>
                            <p>{wp.i18n.__('Browse, search and export your form submissions.', 'formrio-addons-for-wpforms')}</p>
                        </div>

                        <FormSelector
                            forms={forms}
                            activeFormId={activeFormId}
                            onSelect={handleSelectForm}
                            isLoading={formsLoading}
                        />
                    </div>

                    <div className="fawpf-entries-main">

                {!activeFormId && !formsLoading &&
                    <div className="fawpf-entries-intro">
                        <span className="intro-icon">
                            <i className="dashicons dashicons-database-view"></i>
                        </span>

                        <h3>{wp.i18n.__('To view data, please select a form', 'formrio-addons-for-wpforms')}</h3>

                        <p>
                            {wp.i18n.__('Once selected, the data will be displayed on the screen. The data can be filtered according to the desired parameters. The data can also be exported into a spreadsheet for further analysis.', 'formrio-addons-for-wpforms')}
                        </p>
                    </div>
                }

                {!!activeFormId &&
                    <>
                        <Toolbar
                            search={search}
                            setSearch={setSearch}
                            status={status}
                            setStatus={value => { setStatus(value); setPage(1); }}
                            dateRange={dateRange}
                            onDateChange={ranges => { setDateRange([ranges.selection]); setPage(1); }}
                            onClearDate={() => { setDateRange([{ startDate: null, endDate: null, key: 'selection' }]); setPage(1); }}
                            selectedCount={selectedIds.length}
                            onBulkRead={() => bulkUpdateStatus(selectedIds, 'read')}
                            onBulkUnread={() => bulkUpdateStatus(selectedIds, 'unread')}
                            onBulkDelete={() => bulkDelete(selectedIds)}
                            exportUrl={exportUrl}
                        />

                        {hasSubmissions && <Chart stats={stats} />}

                        <EntriesTable
                            rows={rows}
                            fields={fields}
                            totalRows={totalRows}
                            perPage={PER_PAGE}
                            currentPage={page}
                            onChangePage={newPage => { setPage(newPage); clearSelection(); }}
                            onChangeRowsPerPage={() => {}}
                            onSort={(column, sortDirection) => {
                                if (column.sortField) {
                                    setOrderby(column.sortField);
                                    setOrder(sortDirection);
                                }
                            }}
                            onSelectionChange={setSelectedIds}
                            clearSelectionToggle={clearSelectionToggle}
                            onRowClick={handleRowClick}
                            onDeleteEntry={handleDeleteEntry}
                            isLoading={isLoading}
                            hasActiveFilters={hasActiveFilters}
                            onClearFilters={clearFilters}
                        />
                    </>
                }

                    </div>

                </div>
            </main>

            <EntryDetail
                isOpen={detailOpen}
                isLoading={detailLoading}
                entry={activeEntry}
                fields={fields}
                onClose={handleCloseDetail}
                onDelete={handleDeleteEntry}
            />

        </>
    );
}
