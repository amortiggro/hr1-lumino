@extends('layouts.app')

@section('title', 'Calendar - Tiny Dashboard')

@section('styles')
  <link rel="stylesheet" href="{{ asset('css/fullcalendar.css') }}">
  <style>
    /* FullCalendar Dark Mode Styles */
    body[style*="background-color: #212529"] .fc,
    body[style*="background-color: rgb(33, 37, 41)"] .fc {
    background: #343a40 !important;
    color: #e9ecef !important;
    }

    body[style*="background-color: #212529"] .fc-toolbar,
    body[style*="background-color: rgb(33, 37, 41)"] .fc-toolbar {
    background: #495057 !important;
    color: #e9ecef !important;
    }

    body[style*="background-color: #212529"] .fc-toolbar h2,
    body[style*="background-color: rgb(33, 37, 41)"] .fc-toolbar h2 {
    color: #e9ecef !important;
    }

    body[style*="background-color: #212529"] .fc-button,
    body[style*="background-color: rgb(33, 37, 41)"] .fc-button {
    background: #495057 !important;
    border-color: #6c757d !important;
    color: #e9ecef !important;
    }

    body[style*="background-color: #212529"] .fc-button:hover,
    body[style*="background-color: rgb(33, 37, 41)"] .fc-button:hover {
    background: #6c757d !important;
    border-color: #adb5bd !important;
    }

    body[style*="background-color: #212529"] .fc-button-primary,
    body[style*="background-color: rgb(33, 37, 41)"] .fc-button-primary {
    background: #1b68ff !important;
    border-color: #1b68ff !important;
    color: white !important;
    }

    body[style*="background-color: #212529"] .fc-button-primary:hover,
    body[style*="background-color: rgb(33, 37, 41)"] .fc-button-primary:hover {
    background: #0056b3 !important;
    border-color: #0056b3 !important;
    }

    body[style*="background-color: #212529"] .fc-day-header,
    body[style*="background-color: rgb(33, 37, 41)"] .fc-day-header {
    background: #495057 !important;
    color: #adb5bd !important;
    border-color: #6c757d !important;
    }

    body[style*="background-color: #212529"] .fc-day,
    body[style*="background-color: rgb(33, 37, 41)"] .fc-day {
    background: #343a40 !important;
    border-color: #495057 !important;
    }

    body[style*="background-color: #212529"] .fc-day-number,
    body[style*="background-color: rgb(33, 37, 41)"] .fc-day-number {
    color: #e9ecef !important;
    }

    body[style*="background-color: #212529"] .fc-day.fc-today,
    body[style*="background-color: rgb(33, 37, 41)"] .fc-day.fc-today {
    background: #495057 !important;
    }

    body[style*="background-color: #212529"] .fc-day.fc-other-month,
    body[style*="background-color: rgb(33, 37, 41)"] .fc-day.fc-other-month {
    background: #2c3136 !important;
    color: #6c757d !important;
    }

    body[style*="background-color: #212529"] .fc-event,
    body[style*="background-color: rgb(33, 37, 41)"] .fc-event {
    background: #1b68ff !important;
    border-color: #1b68ff !important;
    color: white !important;
    }

    body[style*="background-color: #212529"] .fc-event.fc-event-success,
    body[style*="background-color: rgb(33, 37, 41)"] .fc-event.fc-event-success {
    background: #3ad29f !important;
    border-color: #3ad29f !important;
    color: #343a40 !important;
    }

    body[style*="background-color: #212529"] .fc-event.fc-event-warning,
    body[style*="background-color: rgb(33, 37, 41)"] .fc-event.fc-event-warning {
    background: #ffc107 !important;
    border-color: #ffc107 !important;
    color: #343a40 !important;
    }

    body[style*="background-color: #212529"] .fc-event.fc-event-info,
    body[style*="background-color: rgb(33, 37, 41)"] .fc-event.fc-event-info {
    background: #17a2b8 !important;
    border-color: #17a2b8 !important;
    color: white !important;
    }

    body[style*="background-color: #212529"] .fc-list-item,
    body[style*="background-color: rgb(33, 37, 41)"] .fc-list-item {
    background: #343a40 !important;
    border-color: #495057 !important;
    color: #e9ecef !important;
    }

    body[style*="background-color: #212529"] .fc-list-item:hover,
    body[style*="background-color: rgb(33, 37, 41)"] .fc-list-item:hover {
    background: #495057 !important;
    }

    body[style*="background-color: #212529"] .fc-list-item-title,
    body[style*="background-color: rgb(33, 37, 41)"] .fc-list-item-title {
    color: #e9ecef !important;
    }

    body[style*="background-color: #212529"] .fc-list-item-time,
    body[style*="background-color: rgb(33, 37, 41)"] .fc-list-item-time {
    color: #adb5bd !important;
    }

    body[style*="background-color: #212529"] .fc-timegrid-slot,
    body[style*="background-color: rgb(33, 37, 41)"] .fc-timegrid-slot {
    background: #343a40 !important;
    border-color: #495057 !important;
    }

    body[style*="background-color: #212529"] .fc-timegrid-slot-label,
    body[style*="background-color: rgb(33, 37, 41)"] .fc-timegrid-slot-label {
    color: #adb5bd !important;
    }

    body[style*="background-color: #212529"] .fc-col-header,
    body[style*="background-color: rgb(33, 37, 41)"] .fc-col-header {
    background: #495057 !important;
    }

    body[style*="background-color: #212529"] .fc-scrollgrid,
    body[style*="background-color: rgb(33, 37, 41)"] .fc-scrollgrid {
    border-color: #495057 !important;
    }

    body[style*="background-color: #212529"] .fc-scrollgrid-section-header,
    body[style*="background-color: rgb(33, 37, 41)"] .fc-scrollgrid-section-header {
    background: #495057 !important;
    }

    body[style*="background-color: #212529"] .fc-scrollgrid-section-body,
    body[style*="background-color: rgb(33, 37, 41)"] .fc-scrollgrid-section-body {
    background: #343a40 !important;
    }
  </style>
@endsection

@section('content')
  <div class="row justify-content-center">
    <div class="col-12">
    <div class="row align-items-center my-3">
      <div class="col">
      <h2 class="page-title">Calendar</h2>
      </div>
      <div class="col-auto">
      <button type="button" class="btn" data-toggle="modal" data-target=".modal-calendar">
        <span class="fe fe-filter fe-16 text-muted"></span>
      </button>
      <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#eventModal">
        <span class="fe fe-plus fe-16 mr-3"></span>New Event
      </button>
      </div>
    </div>

    <!-- FullCalendar Display -->
    <div id='calendar'></div>

    <!-- New Event Modal -->
    <div class="modal fade" id="eventModal" tabindex="-1" role="dialog" aria-labelledby="eventModalLabel"
      aria-hidden="true">
      <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
        <h5 class="modal-title" id="varyModalLabel">New Event</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
        </div>
        <div class="modal-body p-4">
        <form>
          <div class="form-group">
          <label for="eventTitle" class="col-form-label">Title</label>
          <input type="text" class="form-control" id="eventTitle" placeholder="Add event title">
          </div>
          <div class="form-group">
          <label for="eventNote" class="col-form-label">Note</label>
          <textarea class="form-control" id="eventNote" placeholder="Add some note for your event"></textarea>
          </div>
          <div class="form-row">
          <div class="form-group col-md-8">
            <label for="eventType">Event type</label>
            <select id="eventType" class="form-control">
            <option value="work">Work</option>
            <option value="home">Home</option>
            </select>
          </div>
          </div>
          <div class="form-row">
          <div class="form-group col-md-6">
            <label for="date-input1">Start Date</label>
            <div class="input-group">
            <div class="input-group-prepend">
              <div class="input-group-text" id="button-addon-date">
              <span class="fe fe-calendar fe-16"></span>
              </div>
            </div>
            <input type="date" class="form-control" id="start-date">
            </div>
          </div>
          <div class="form-group col-md-6">
            <label for="startDate">Start Time</label>
            <div class="input-group">
            <div class="input-group-prepend">
              <div class="input-group-text" id="button-addon-time">
              <span class="fe fe-clock fe-16"></span>
              </div>
            </div>
            <input type="time" class="form-control" id="start-time">
            </div>
          </div>
          </div>
        </form>
        </div>
        <div class="modal-footer d-flex justify-content-between">
        <div class="custom-control custom-switch">
          <input type="checkbox" class="custom-control-input" id="RepeatSwitch" checked>
          <label class="custom-control-label" for="RepeatSwitch">All day</label>
        </div>
        <button type="button" class="btn mb-2 btn-primary">Save Event</button>
        </div>
      </div>
      </div>
    </div>
    </div>
  </div>
@endsection

@section('scripts')
  <script>
    /** full calendar */
    var calendarEl = document.getElementById('calendar');
    if (calendarEl) {
    document.addEventListener('DOMContentLoaded', function () {
      var calendar = new FullCalendar.Calendar(calendarEl, {
      plugins: ['dayGrid', 'timeGrid', 'list', 'bootstrap'],
      timeZone: 'UTC',
      themeSystem: 'bootstrap',
      header: {
        left: 'today, prev, next',
        center: 'title',
        right: 'dayGridMonth,timeGridWeek,timeGridDay,listMonth'
      },
      buttonIcons: {
        prev: 'fe-arrow-left',
        next: 'fe-arrow-right',
        prevYear: 'left-double-arrow',
        nextYear: 'right-double-arrow'
      },
      weekNumbers: true,
      eventLimit: true, // allow "more" link when too many events
      events: [
        {
        title: 'New Year',
        start: '2024-01-01',
        className: 'fc-event-primary'
        },
        {
        title: 'Meeting',
        start: '2024-01-04',
        className: 'fc-event-warning'
        },
        {
        title: 'Workshop',
        start: '2024-01-09',
        className: 'fc-event-success'
        },
        {
        title: 'Conference',
        start: '2024-01-15',
        className: 'fc-event-info'
        },
        {
        title: 'Review',
        start: '2024-01-20',
        className: 'fc-event-primary'
        },
        {
        title: 'Deadline',
        start: '2024-01-25',
        className: 'fc-event-warning'
        },
        {
        title: 'Launch',
        start: '2024-01-30',
        className: 'fc-event-success'
        }
      ]
      });
      calendar.render();
    });
    }
  </script>
@endsection