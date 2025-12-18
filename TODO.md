# Fix Duplicate Entry Error in Attendance Check-in

## Information Gathered
- Error: Duplicate entry '82-2025-12-15' for key 'attendances.attendances_user_id_date_unique'
- Root cause: Logic flaw in checkIn method trying to create duplicate attendance record
- Database has unique constraint on (user_id, date)
- Current code only checks if check_in exists, but doesn't handle existing records properly

## Plan
1. Fix the checkIn method logic to use updateOrCreate or proper conditional update
2. Ensure consistent error handling
3. Test the fix

[p]

## Files to Edit
- ✅ app/Http/Controllers/AttendanceController.php - Fix checkIn method (Updated with soft delete handling)

## Root Cause Identified
- The issue is caused by soft-deleted attendance records that are not found by updateOrCreate
- Laravel's updateOrCreate excludes soft-deleted records by default
- This causes duplicate key violations when trying to create new records

## Solution Applied
- Changed to use withTrashed() to include soft-deleted records
- Added manual restore and update logic for existing records
- Properly handles both soft-deleted and active records

## Followup Steps
- Test the attendance check-in functionality
- Verify no duplicate errors occur
