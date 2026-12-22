<?php
$con = mysqli_connect('127.0.0.1', 'root', '', 'aghsan.sql');
$bookingsByDate = [];

if ($con) {
    mysqli_set_charset($con, 'utf8mb4');
    $sql = "SELECT
                b.id,
                b.customer_first_name,
                b.customer_last_name,
                b.booking_city,
                b.booking_address,
                b.start_datetime,
                b.status,
                s.title AS service_title
            FROM `bookings` b
            LEFT JOIN `services` s ON b.service_id = s.id
            ORDER BY b.start_datetime ASC";
    $res = mysqli_query($con, $sql);
    if ($res) {
        while ($row = mysqli_fetch_assoc($res)) {
            $dt = $row['start_datetime'] ?? '';
            $dateKey = substr($dt, 0, 10);
            if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateKey)) {
                if (!isset($bookingsByDate[$dateKey])) {
                    $bookingsByDate[$dateKey] = [];
                }
                $bookingsByDate[$dateKey][] = [
                    'id' => (int)$row['id'],
                    'customer' => trim(($row['customer_first_name'] ?? '') . ' ' . ($row['customer_last_name'] ?? '')),
                    'service' => $row['service_title'] ?? 'خدمة',
                    'location' => trim(($row['booking_city'] ?? '') . ' - ' . ($row['booking_address'] ?? ''), ' -'),
                    'time' => strlen($dt) >= 16 ? substr($dt, 11, 5) : '',
                    'status' => $row['status'] ?? 'pending'
                ];
            }
        }
    }
}
$bookingsJson = json_encode($bookingsByDate, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
if ($bookingsJson === false) {
    $bookingsJson = '{}';
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <title>التقويم - الحجوزات</title>
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.0/css/bootstrap.min.css"
        integrity="sha384-9gVQ4dYFwwWSjIDZnLEWnxCjeSWFphJiwGPXr1jddIhOegiu1FwO5qRGvFXOdJZ4" crossorigin="anonymous">

    <style>
        body {
            font-family: system-ui, -apple-system, sans-serif;
            background-color: #f5f7f5;
        }
        .card {
            width: 100%;
            max-width: 1100px;
            margin: 0 auto;
        }
        #calendar td {
            height: 78px;
            vertical-align: top;
            cursor: pointer;
            transition: background-color 0.15s ease;
        }
        #calendar td.has-day:hover {
            background-color: #eef6ee;
        }
        .booking-badge {
            display: inline-block;
            margin-top: 4px;
            padding: 2px 6px;
            font-size: 11px;
            border-radius: 6px;
            background-color: #2e7d32;
            color: #fff;
            font-weight: 600;
        }
        .selected-day-cell {
            outline: 2px solid #1b5e20;
            outline-offset: -2px;
        }
    </style>
</head>

<body>
    <div class="container mt-3 d-flex justify-content-between align-items-center">
        <div>
            <a href="booking.php" class="btn btn-secondary btn-sm">العودة إلى الحجوزات</a>
            <a href="newbooking.php" class="btn btn-success btn-sm mr-1">+ حجز جديد</a>
        </div>
        <span class="text-muted small">اضغط على أي يوم لعرض حجوزاته</span>
    </div>

    <div class="container mt-3 mb-5">
        <div class="card shadow-sm">
            <h3 class="card-header d-flex justify-content-between align-items-center" id="monthAndYear"></h3>
            <div class="card-body">
                <table class="table table-bordered table-responsive-sm text-right" id="calendar">
                    <thead class="thead-light">
                        <tr>
                            <th>الأحد</th>
                            <th>الإثنين</th>
                            <th>الثلاثاء</th>
                            <th>الأربعاء</th>
                            <th>الخميس</th>
                            <th>الجمعة</th>
                            <th>السبت</th>
                        </tr>
                    </thead>
                    <tbody id="calendar-body"></tbody>
                </table>

                <div class="form-inline mt-2">
                    <button type="button" class="btn btn-outline-primary col-sm-6" id="previous">الشهر السابق</button>
                    <button type="button" class="btn btn-outline-primary col-sm-6" id="next">الشهر التالي</button>
                </div>

                <form class="form-inline mt-3 mb-2" onsubmit="return false;">
                    <label class="lead ml-2" for="month">انتقال إلى:</label>
                    <select class="form-control col-sm-4 ml-2" name="month" id="month">
                        <option value="0">يناير (1)</option>
                        <option value="1">فبراير (2)</option>
                        <option value="2">مارس (3)</option>
                        <option value="3">أبريل (4)</option>
                        <option value="4">مايو (5)</option>
                        <option value="5">يونيو (6)</option>
                        <option value="6">يوليو (7)</option>
                        <option value="7">أغسطس (8)</option>
                        <option value="8">سبتمبر (9)</option>
                        <option value="9">أكتوبر (10)</option>
                        <option value="10">نوفمبر (11)</option>
                        <option value="11">ديسمبر (12)</option>
                    </select>

                    <label for="year" class="sr-only">السنة</label>
                    <select class="form-control col-sm-4" name="year" id="year">
                        <?php for ($y = 2020; $y <= 2030; $y++): ?>
                            <option value="<?= $y ?>"><?= $y ?></option>
                        <?php endfor; ?>
                    </select>
                </form>

                <hr>
                <div id="day-bookings-panel" class="mt-3">
                    <h5 id="selected-date-title" class="mb-3">حجوزات اليوم المحدد</h5>
                    <div id="day-bookings-list" class="text-muted">اختر يوماً من التقويم لعرض التفاصيل.</div>
                </div>
            </div>
        </div>
    </div>

    <script>
        (function () {
            const bookingsData = JSON.parse('<?= $bookingsJson ?>');
            const monthNamesAr = [
                "يناير", "فبراير", "مارس", "أبريل", "مايو", "يونيو",
                "يوليو", "أغسطس", "سبتمبر", "أكتوبر", "نوفمبر", "ديسمبر"
            ];

            const today = new Date();
            let currentMonth = today.getMonth();
            let currentYear = today.getFullYear();

            const monthSelect = document.getElementById("month");
            const yearSelect = document.getElementById("year");
            const monthAndYear = document.getElementById("monthAndYear");
            const prevBtn = document.getElementById("previous");
            const nextBtn = document.getElementById("next");

            function pad2(n) {
                return n < 10 ? "0" + n : "" + n;
            }

            function formatDateKey(year, monthIndex, day) {
                return year + "-" + pad2(monthIndex + 1) + "-" + pad2(day);
            }

            let selectedDateKey = formatDateKey(today.getFullYear(), today.getMonth(), today.getDate());

            function escapeHtml(str) {
                const div = document.createElement("div");
                div.textContent = str == null ? "" : String(str);
                return div.innerHTML;
            }

            function renderBookingsForDate(dateKey) {
                selectedDateKey = dateKey;
                const titleEl = document.getElementById("selected-date-title");
                const listEl = document.getElementById("day-bookings-list");
                const items = bookingsData[dateKey] || [];

                titleEl.textContent = "حجوزات تاريخ: " + dateKey + " (" + items.length + ")";

                if (items.length === 0) {
                    listEl.innerHTML = '<div class="alert alert-light border mb-0">لا توجد حجوزات مسجلة في هذا اليوم.</div>';
                    return;
                }

                let html = '<div class="table-responsive"><table class="table table-sm table-striped table-bordered mb-0">';
                html += '<thead><tr><th>#</th><th>الزبون</th><th>الخدمة</th><th>الوقت</th><th>الموقع</th><th>الحالة</th></tr></thead><tbody>';

                items.forEach(function (b) {
                    html += '<tr>';
                    html += '<td>' + b.id + '</td>';
                    html += '<td>' + escapeHtml(b.customer) + '</td>';
                    html += '<td>' + escapeHtml(b.service) + '</td>';
                    html += '<td>' + escapeHtml(b.time) + '</td>';
                    html += '<td>' + escapeHtml(b.location) + '</td>';
                    html += '<td>' + escapeHtml(b.status) + '</td>';
                    html += '</tr>';
                });

                html += '</tbody></table></div>';
                listEl.innerHTML = html;
            }

            function showCalendar(month, year) {
                const firstDay = new Date(year, month, 1).getDay();
                const daysInMonth = new Date(year, month + 1, 0).getDate();
                const tbl = document.getElementById("calendar-body");
                tbl.innerHTML = "";

                monthAndYear.textContent = monthNamesAr[month] + " " + year;
                monthSelect.value = String(month);
                yearSelect.value = String(year);

                let date = 1;
                for (let i = 0; i < 6; i++) {
                    const row = document.createElement("tr");
                    let hasDay = false;

                    for (let j = 0; j < 7; j++) {
                        const cell = document.createElement("td");
                        if (i === 0 && j < firstDay) {
                            cell.textContent = "";
                        } else if (date > daysInMonth) {
                            cell.textContent = "";
                        } else {
                            const dayNum = date;
                            const dateKey = formatDateKey(year, month, dayNum);
                            const count = (bookingsData[dateKey] || []).length;

                            cell.classList.add("has-day");
                            const numDiv = document.createElement("div");
                            numDiv.textContent = dayNum;
                            cell.appendChild(numDiv);

                            if (
                                dayNum === today.getDate() &&
                                year === today.getFullYear() &&
                                month === today.getMonth()
                            ) {
                                cell.classList.add("bg-primary", "text-white", "font-weight-bold");
                            }

                            if (dateKey === selectedDateKey) {
                                cell.classList.add("selected-day-cell");
                            }

                            if (count > 0) {
                                const badge = document.createElement("span");
                                badge.className = "booking-badge";
                                badge.textContent = count + (count === 1 ? " حجز" : " حجوزات");
                                cell.appendChild(badge);
                            }

                            cell.addEventListener("click", function () {
                                document.querySelectorAll("#calendar td.selected-day-cell").forEach(function (el) {
                                    el.classList.remove("selected-day-cell");
                                });
                                cell.classList.add("selected-day-cell");
                                renderBookingsForDate(dateKey);
                            });

                            hasDay = true;
                            date++;
                        }
                        row.appendChild(cell);
                    }

                    if (hasDay) {
                        tbl.appendChild(row);
                    }
                    if (date > daysInMonth) {
                        break;
                    }
                }
            }

            function goNext() {
                currentYear = currentMonth === 11 ? currentYear + 1 : currentYear;
                currentMonth = (currentMonth + 1) % 12;
                showCalendar(currentMonth, currentYear);
            }

            function goPrevious() {
                currentYear = currentMonth === 0 ? currentYear - 1 : currentYear;
                currentMonth = currentMonth === 0 ? 11 : currentMonth - 1;
                showCalendar(currentMonth, currentYear);
            }

            function goJump() {
                currentYear = parseInt(yearSelect.value, 10);
                currentMonth = parseInt(monthSelect.value, 10);
                showCalendar(currentMonth, currentYear);
            }

            nextBtn.addEventListener("click", goNext);
            prevBtn.addEventListener("click", goPrevious);
            monthSelect.addEventListener("change", goJump);
            yearSelect.addEventListener("change", goJump);

            showCalendar(currentMonth, currentYear);
            renderBookingsForDate(selectedDateKey);
        })();
    </script>

    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"
        integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo"
        crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.0/umd/popper.min.js"
        integrity="sha384-cs/chFZiN24E4KMATLdqdvsezGxaGsi4hLGOzlXwp5UZB1LY//20VyM2taTB4QvJ"
        crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.0/js/bootstrap.min.js"
        integrity="sha384-uefMccjFJAIv6A+rW+L4AHf99KvxDjWSu1z9VI8SKNVmz4sk7buKt/6v9KI65qnm"
        crossorigin="anonymous"></script>
</body>

</html>