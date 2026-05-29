# Statistik Pengunjung - Database Integration Guide

## Overview

The visitor statistics dashboard now displays real data aggregated from the queue system. Data is stored in a separate historical table (`tbl_statistik_harian`) to ensure statistics persist even when old queue records are deleted.

## Database Schema

### New Table: `tbl_statistik_harian`

```sql
CREATE TABLE `tbl_statistik_harian` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `tanggal` date NOT NULL UNIQUE,
  `pst_count` smallint(6) NOT NULL DEFAULT 0,
  `ppid_count` smallint(6) NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

- **tanggal**: Date (YYYY-MM-DD)
- **pst_count**: Total visitors for PST service on that day
- **ppid_count**: Total visitors for PPID service on that day
- **created_at**: When record was created
- **updated_at**: When record was last updated

## Files Added/Modified

### New Files:
1. **aggregate-stats.php** - Aggregates daily visitor counts from queue tables
2. **get-monthly-stats.php** - API endpoint to retrieve statistics by month
3. **STATISTICS_README.md** - This file

### Modified Files:
1. **database/db_antrian.sql** - Added `tbl_statistik_harian` table definition
2. **statistik-pengunjung/index.php** - Updated dashboard to query real data

## How It Works

### 1. Data Aggregation Process

**Daily Aggregation Script** (`aggregate-stats.php`):
- Counts completed queue entries from `tbl_antrian_pst` and `tbl_antrian_ppid`
- Groups by date
- Stores totals in `tbl_statistik_harian`
- Should run once daily at end of day

### 2. Data Retrieval

**API Endpoint** (`get-monthly-stats.php`):
- Accepts month (`bulan`) and year (`tahun`) parameters
- Returns statistics grouped by 4 weeks
- Dashboard uses this to display chart data

### 3. Dashboard Display

**Dashboard Page** (`statistik-pengunjung/index.php`):
- Loads all 12 months of data on page load
- Displays grouped bar chart with PST vs PPID comparison
- Users can switch between months using filter buttons
- Chart updates in real-time when month is changed

## Usage

### Manual Aggregation (Run Once a Day)

Run the aggregation script for yesterday's data:

```bash
php /path/to/statistik-pengunjung/aggregate-stats.php
```

To aggregate for a specific date:

```bash
php /path/to/statistik-pengunjung/aggregate-stats.php?date=2024-05-20
```

### Automated Aggregation (Cron Job)

Add this line to your crontab to run aggregation at 11:59 PM daily:

```bash
59 23 * * * /usr/bin/php /path/to/statistik-pengunjung/aggregate-stats.php
```

For cPanel users:
1. Go to cPanel → Cron Jobs
2. Add new cron job
3. Command: `/usr/bin/php /path/to/statistik-pengunjung/aggregate-stats.php`
4. Time: Choose 11:59 PM

### Testing the System

1. **Test Aggregation**:
   ```bash
   curl "http://yoursite.com/statistik-pengunjung/aggregate-stats.php"
   ```

2. **Test API**:
   ```bash
   curl "http://yoursite.com/statistik-pengunjung/get-monthly-stats.php?bulan=1&tahun=2024"
   ```

3. **View Dashboard**:
   - Open `http://yoursite.com/statistik-pengunjung/`
   - Select different months to view statistics

## Data Flow Diagram

```
Queue Tables (Daily Operations)
├── tbl_antrian_pst
└── tbl_antrian_ppid
        ↓
   [aggregate-stats.php]
   (Runs daily at 23:59)
        ↓
tbl_statistik_harian (Historical Data)
   - Preserves daily counts
   - Isolated from queue deletions
        ↓
   [get-monthly-stats.php]
   (API Endpoint)
        ↓
Dashboard (statistik-pengunjung/)
   - Loads all months on page load
   - Displays chart with real data
   - Month filter buttons update chart
```

## Benefits

✅ **Data Persistence**: Historical data survives queue record deletions
✅ **Performance**: Dashboard queries historical table instead of raw queue data
✅ **Accuracy**: Daily snapshots prevent data inconsistencies
✅ **Flexibility**: Easy to archive or analyze historical trends
✅ **Scalability**: Separates analytics from operational data

## Troubleshooting

### Dashboard shows "0" for all values
- Ensure `tbl_statistik_harian` table exists (check db_antrian.sql)
- Verify aggregation script has run at least once
- Check that queue data exists in `tbl_antrian_pst` and `tbl_antrian_ppid`

### API returns empty months
- Ensure aggregation was run for dates in the requested month
- Check database connection in `config/database.php`
- Review browser console for JavaScript errors

### Cron job not running
- Verify PHP CLI is available: `which php`
- Check server cron logs
- Test manual execution: `php aggregate-stats.php`

## Next Steps

1. ✅ Database table created
2. ✅ Aggregation script ready
3. ✅ Dashboard updated to use real data
4. ⏳ **Schedule aggregation** - Set up cron job for daily runs
5. ⏳ **Backfill historical data** - Run aggregation for past dates if needed

## Support

For issues or questions:
- Check this README file
- Review script output/logs
- Verify database connectivity
- Test API endpoints manually

---

**Last Updated**: May 23, 2026
**System Version**: 1.0
