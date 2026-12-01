# UniNexus — Features 7 and 8 SRS

**Project:** UniNexus  
**Course:** CSE 470 | **Section:** 09 | **Group:** Group 3  
**Architecture:** Laravel 10 MVC, Blade, and MySQL

## Feature 7: Consultation Slot Booking & Meeting Scheduler

Supervisors and coordinators publish consultation slots with a date, start and end time, and room or meeting link. The system prevents overlapping slots for the same supervisor or room/link. Students can book an available slot for a team of which they are a member. A team cannot hold multiple upcoming bookings with the same supervisor. Students, supervisors, and coordinators may cancel eligible bookings.

## Feature 8: Meeting Minutes & Action Item Tracker

Authorized users can record discussion minutes for a booked team consultation. Multiple semicolon or newline-separated action items are stored separately. Each item can be assigned to a team student and given a due date and status. Students and supervisors can update item status without changing items belonging to another team or another supervisor's consultation.
