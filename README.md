# SMS Notifications – PHP

This sample app demonstrates how to automate a vacation rental notification workflow using [Twilio SMS][twilio-sms] and PHP, powered by the [Mezzio][mezzio] framework.
A host can notify guests of a reservation request via SMS and accept or reject it, by replying to the message.

## Workflow

1. A host creates a property listing via the API
2. A guest submits a reservation request
3. The host receives an SMS with the request details
4. The host replies `ACCEPT <id>` or `REJECT <id>`
5. The guest is notified of the outcome via SMS

## Prerequisites

- [PHP][php] 8.5 or higher
- A [Twilio account][try-twilio] with an SMS-enabled phone number
- A public URL for your webhook (use [ngrok][ngrok] for local development)

## Setup

1. **Install dependencies**

   ```bash
   composer install
   ```

1. **Configure environment variables**

   ```bash
   cp .env.example .env
   ```

   Open _.env_, and fill in your Twilio credentials:

   ```ini
   TWILIO_ACCOUNT_SID=ACxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx
   TWILIO_AUTH_TOKEN=your_auth_token_here
   TWILIO_PHONE_NUMBER=+15551234567
   ```

   Your Account SID and Auth Token are on the [Twilio Console dashboard][twilio-console-dashboard].

1. **Configure your Twilio webhook**

   In the [Twilio Console][twilio-console], go to your phone number's settings and set the **A message comes in** webhook to:

   ```bash
   https://your-domain/webhook/sms
   ```

   For local development, use ngrok to expose your server:

   ```bash
   ngrok http 3000
   ```

1. **Start the server**

   ```bash
   composer serve
   ```

1. **Open the test UI**

   Navigate to [http://localhost:3000][local-all] in your browser.
   The test UI lets you walk through the full workflow without needing to write any code or use a tool like [Resterm][resterm].

## Test UI

The app serves a simple browser-based test interface at `/`.
It walks you through the workflow in three steps:

1. **Create a Property** — enter a name, address, and host phone number
2. **Request a Reservation** — enter guest details and dates; the property ID is auto-filled from step 1. This triggers an SMS to the host.
3. **Check Reservation Status** — look up whether the reservation is pending, accepted, or rejected; the reservation ID is auto-filled from step 2.

Each step shows the API response inline so you can see exactly what happened.

## API Endpoints

### Create a property

```http
POST /properties
Content-Type: application/json

{
  "name": "Beach House",
  "address": "123 Ocean Ave",
  "hostPhone": "+15551234567"
}
```

### Request a reservation

```http
POST /reservations
Content-Type: application/json

{
  "propertyId": "1",
  "guestName": "Jane Doe",
  "guestPhone": "+15559876543",
  "checkIn": "2025-07-01",
  "checkOut": "2025-07-07"
}
```

### Check reservation status

```http
GET /reservations/<id>
```

### SMS webhook (called by Twilio)

```http
POST /webhook/sms
```

The host responds to the SMS notification by replying:

- `ACCEPT <reservationId>` — accepts the request and notifies the guest
- `REJECT <reservationId>` — rejects the request and notifies the guest

[mezzio]: https://docs.mezzio.dev/mezzio/
[ngrok]: https://ngrok.com
[php]: https://php.net
[resterm]: https://github.com/unkn0wn-root/resterm/
[try-twilio]: https://www.twilio.com/try-twilio
[twilio-console]: https://console.twilio.com
[twilio-console-dashboard]: https://console.twilio.com
[twilio-sms]: https://www.twilio.com/docs/sms
