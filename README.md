# Use case
- I’m an entrepreneur publishing new pitch with title, industry, funding amount and location.
- I as investor have settings with preferred industries, preferred location and min and max investment, and I want to receive notifications for every matching pitch with summary.

---

# Solution

## Event flow

- Entrepreneur publishes pitch
- System dispatches `PitchPublishedEvent`
- Listener of event:
    - Runs matching logic
    - Creates notifications
    - Dispatches async email jobs

## Component flow

- PitchController:
- Persist Pitch
- Dispatch `PitchPublishedEvent`
- Listener:
    - Match investors
    - Create notification records
    - Dispatch async email messages
- Messenger Worker:
    - Send email via Mailer

## Matching logic

All matches must be true:

- Industry match
- Funding amount within range
- Location match

We can use pure DB filters with Doctrine with joins or, according to database structure, use pre-filter (views) and finally filter on application side. Optimize SQL if needed.

## Technical mandatories

- Run matching synchronously
- Send emails synchronously
- Use Symfony Messenger
- Push job to queue
- Worker processes matching + email sending
- Immediate HTTP response
- Retry handling
- Failure isolation

---

# Implementation

## Components to create or use

- Entities
  - Pitch
  - Investor
  - InvestorPreferences
  - PitchNotification

- Services
  - PitchMatcherService
  - NotificationService

- PitchPublishedEvent
- SendPitchNotificationMessage (Symfony Messenger)

## Database changes

### Existing

- pitch
- investor

### New

- investor_preferences
  - id
  - investor_id
  - preferred_industries (JSON or ref table)
  - min_investment
  - max_investment
  - preferred_locations (JSON or ref table)

- pitch_notification
  - id
  - pitch_id
  - investor_id
  - sent_at
  - email_status (sent, failed)
  - opened_at
  - clicked_at

---

# Testing plan

## Unit tests

- Matching logic
- Simulate pitch publication
- Assert notifications created
- Edge cases

  - Empty location preference
  - Boundary investment values
  - Case sensitivity in industry

## Integration tests

- Command execution
- Repository filtering
- API calls

## Manual or auto QA on frontend

- Investors sign up
- Configure preferences
- Entrepreneurs sign up
- Create pitch
- Check cases to receive notifications
- Check cases to not receive notifications