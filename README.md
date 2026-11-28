# Home of Hope · Website and Android API

[![Website PHP Checks](https://github.com/CeejayAlughere/HomeOfHopeProject/actions/workflows/php-checks.yml/badge.svg?branch=main)](https://github.com/CeejayAlughere/HomeOfHopeProject/actions/workflows/php-checks.yml)

Home of Hope is a PHP and MySQL website built for our XISD6329 team project for Siyazigabisa Home of Hope. Members can choose a fundraising cause, record a contribution in South African rand and see it in their donation history. A contribution recorded on the Android app appears in the same website admin dashboard. The project tracks contributions without moving money.

**[Watch the project demo](https://youtu.be/nTzSagurRYw)** · **[Explore the companion Android app](https://github.com/CeejayAlughere/HomeOfHopeApp)**

## My contribution

I connected the Android app to the website’s PHP API so members could use the same account on both platforms. I also worked on linking donations to individual causes. That lets a member see how much a fundraiser has raised and lets an administrator see which cause a donation supports.

One case I tested was losing the connection during a donation. If the server has already saved it, a retry with the same request ID and donation details returns the original donation ID. The member can recover the result without recording a second contribution. [Donation endpoint](api/donate.php)

## Explore the project

- **Fundraising.** The website and Android API use one PHP query to total the donations linked to each active cause. Both display progress against the same fundraising goal. [Cause calculations](cause_repository.php) · [Android API endpoint](api/causes.php)
- **Member accounts.** The website uses PHP sessions. The Android app signs in through the API and receives an expiring bearer token. Both use the same member records. [Website accounts](auth.php) · [API authentication](api/bootstrap.php)
- **NGO administration.** Staff can review donations by cause, manage volunteer applications, read contact messages and export records as CSV. [Admin pages](admin/) · [CSV export](admin/handlers/export_csv.php)
- **Community pages.** Visitors can browse events, volunteer, contact the organisation and subscribe to its newsletter. [Events](event.php) · [Volunteer form](volunteer.php) · [Contact form](contact.php)

## Automated checks

GitHub Actions runs on pushes and pull requests using PHP 8.2. It validates the Composer files, installs dependencies, checks every tracked PHP file for syntax errors and runs the Firebase claim tests. Those tests include expired tokens, unverified email addresses and tokens issued for a different project. [Workflow](.github/workflows/php-checks.yml) · [Test cases](tests/firebase_claims_test.php)

## Run locally

<details>
<summary>Set up a fresh local copy with XAMPP and Composer</summary>

Use Apache, PHP 8.2 with PDO MySQL, cURL, OpenSSL and mbstring, Composer 2, and MariaDB. Place the repository in the Apache document root under the name <code>HomeOfHopeProject</code>. On macOS with XAMPP, the document root is typically <code>/Applications/XAMPP/xamppfiles/htdocs</code>.

1. Start Apache and the database in XAMPP. From the project root, run `composer install`.
2. Create an **empty** local database named `homeofhope`. In phpMyAdmin, select it and import [the base schema](DB/homeofhope.sql), then [the admin migration](DB/admin_migration.sql). These steps are for a new installation.
3. From the project root, initialise the member table and donation fields using the project's PHP function. Use the PHP executable from your XAMPP installation if needed.

   ```sh
   php -r 'require "auth.php"; getPDO();'
   ```

4. In the same database, import [the causes migration](DB/causes_migration.sql), then [the Google accounts migration](DB/google_accounts.sql).
5. For the Android donation endpoint, run the following SQL once on the fresh database. The endpoint expects a request ID column and a unique index per member that the bundled imports omit.

   ```sql
   ALTER TABLE donations
       ADD COLUMN client_request_id CHAR(36) NULL,
       ADD UNIQUE KEY uq_donations_member_request (user_id, client_request_id);
   ```

6. Open `http://localhost/HomeOfHopeProject/` and select **Causes** to see the seeded fundraisers. To check the API route separately, open `http://localhost/HomeOfHopeProject/api/health.php` and look for `"success": true`.

The local defaults use the database name `homeofhope` on `localhost`. For a different database account, update the settings in [member authentication](auth.php), [admin configuration](admin/config.php) and the public form handlers you intend to use. Some page assets load from external services.

</details>
