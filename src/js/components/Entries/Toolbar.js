import { Search } from "lucide-react";
import { DateRangePicker } from 'react-date-range';

import 'react-date-range/dist/styles.css';
import 'react-date-range/dist/theme/default.css';

const { useState } = React;

export default function Toolbar({
    search,
    setSearch,
    status,
    setStatus,
    dateRange,
    onDateChange,
    onClearDate,
    selectedCount,
    onBulkRead,
    onBulkUnread,
    onBulkDelete,
    exportUrl,
}) {

    const [pickerOpen, setPickerOpen] = useState(false);

    const statusPills = [
        { value: 'all', label: wp.i18n.__('All', 'formrio-addons-for-wpforms') },
        { value: 'unread', label: wp.i18n.__('Unread', 'formrio-addons-for-wpforms') },
        { value: 'read', label: wp.i18n.__('Read', 'formrio-addons-for-wpforms') },
    ];

    const hasDateRange = !!(dateRange[0].startDate && dateRange[0].endDate && dateRange[0].key);

    return (
        <div className="fawpf-entries-toolbar">

            <div className="fawpf-search">
                <Search className="search-icon" aria-hidden="true" />

                <input
                    type="text"
                    className="search-box"
                    placeholder={wp.i18n.__('Search entries', 'formrio-addons-for-wpforms')}
                    value={search}
                    onChange={e => setSearch(e.target.value)}
                />

                {'' !== search &&
                    <i className="dashicons dashicons-no-alt" onClick={() => setSearch('')}></i>
                }
            </div>

            <div className="fawpf-pills status-pills">
                {statusPills.map(({ value, label }) => (
                    <button
                        key={value}
                        type="button"
                        className={`fawpf-pill ${status === value ? 'is-active' : ''}`}
                        onClick={() => setStatus(value)}
                    >
                        {label}
                    </button>
                ))}
            </div>

            <div className="fawpf-date-filter">
                <button
                    type="button"
                    className="fawpf-btn-ghost date-toggle"
                    onClick={() => setPickerOpen(!pickerOpen)}
                >
                    <i className="dashicons dashicons-calendar-alt"></i>
                    {wp.i18n.__('Date Range', 'formrio-addons-for-wpforms')}
                </button>

                {hasDateRange &&
                    <button type="button" className="date-clear" onClick={onClearDate} title={wp.i18n.__('Clear date filter', 'formrio-addons-for-wpforms')}>
                        <i className="dashicons dashicons-no-alt"></i>
                    </button>
                }

                {pickerOpen &&
                    <div className="date-picker-popover">
                        <div className="date-picker-body">
                            <DateRangePicker
                                editableDateInputs={true}
                                onChange={onDateChange}
                                showSelectionPreview={true}
                                moveRangeOnFirstSelection={false}
                                ranges={dateRange}
                                maxDate={new Date()}
                                months={2}
                                direction="horizontal"
                                rangeColors={['#cd6622']}
                            />
                        </div>

                        <div className="date-picker-footer">
                            <button type="button" className="fawpf-btn-primary" onClick={() => setPickerOpen(false)}>
                                {wp.i18n.__('Apply', 'formrio-addons-for-wpforms')}
                            </button>
                        </div>
                    </div>
                }
            </div>

            {selectedCount > 0 &&
                <div className="fawpf-bulk-actions">
                    <span className="bulk-count">
                        {wp.i18n.sprintf(wp.i18n.__('%d selected', 'formrio-addons-for-wpforms'), selectedCount)}
                    </span>

                    <button type="button" className="components-button" onClick={onBulkRead}>
                        {wp.i18n.__('Mark Read', 'formrio-addons-for-wpforms')}
                    </button>

                    <button type="button" className="components-button" onClick={onBulkUnread}>
                        {wp.i18n.__('Mark Unread', 'formrio-addons-for-wpforms')}
                    </button>

                    <button type="button" className="components-button is-danger" onClick={onBulkDelete}>
                        {wp.i18n.__('Delete', 'formrio-addons-for-wpforms')}
                    </button>
                </div>
            }

            <a className="fawpf-btn-primary export-btn" href={exportUrl} target="_blank" rel="noreferrer">
                <i className="dashicons dashicons-download"></i>
                {wp.i18n.__('Export CSV', 'formrio-addons-for-wpforms')}
            </a>

        </div>
    );
}
