<?php
/**
 * api.exponential.earth/call-in-api/: the call-in API of install.exponential.earth, where every Exponential install
 * path and upgrade reports (POST /api/v1/telemetry), its schema and its public aggregates.
 */
$schema = 'https://install.exponential.earth/schema/telemetry.schema.json';
?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Exponential : API Documentation : Install and upgrade call-in API</title>
    <link rel="stylesheet" type="text/css" href="/design/api/stylesheets/bootstrap.min.css" />
    <link rel="stylesheet" type="text/css" href="/design/api/stylesheets/bootstrap-responsive.min.css" />
    <link rel="stylesheet" type="text/css" href="/design/api/stylesheets/main.css" />
</head>
<body>
<div class="container">
    <p><a href="/">API Documentation Portal</a></p>
    <h1>Install and upgrade call-in API</h1>
    <p class="lead">Every Exponential install path and every upgrade reports, anonymously, to one address at
        install.exponential.earth. The totals are public on
        <a href="https://exponential.earth/download/statistics#setup-wizard">exponential.earth/download/statistics</a>.</p>

    <h2>Endpoints</h2>
    <table class="table table-bordered">
        <thead><tr><th>Method and path</th><th>What</th></tr></thead>
        <tbody>
            <tr><td><code>POST https://install.exponential.earth/api/v1/telemetry</code></td><td>The call-in address of every report: a <code>run</code> (schema 2) from any install path, and the Exponential Installer's schema 1 reports. Body: JSON (<code>application/json</code>, or <code>text/plain</code> from a browser beacon), at most 4 KB. Answers 204 stored, 400 not of the schema, 405, 413, 429 (Retry-After), 503.</td></tr>
            <tr><td><code>GET <?php echo htmlspecialchars( $schema ); ?></code></td><td>The JSON schema (draft 2020-12) of every report.</td></tr>
            <tr><td><code>GET https://install.exponential.earth/api/v1/stats/runs</code></td><td>The public aggregates: totals, per install path, per version, our own automation on its own line, upgrades from and to a version per month, daily series. Never a single run.</td></tr>
            <tr><td><code>POST https://install.exponential.earth/api/v1/report</code></td><td>The installer's earlier address for schema 1; still accepted, and stored in the same place.</td></tr>
        </tbody>
    </table>

    <h2>A run (schema 2)</h2>
    <table class="table table-bordered">
        <thead><tr><th>Field</th><th>Value</th></tr></thead>
        <tbody>
            <tr><td><code>kind</code>, <code>schema</code></td><td><code>"run"</code>, <code>2</code> (required)</td></tr>
            <tr><td><code>run_id</code></td><td>32 lowercase hex characters, random, made for one run; every report of the run carries it, so the run counts once (required)</td></tr>
            <tr><td><code>type</code></td><td><code>install</code> (default) or <code>upgrade</code>; an upgrade is never counted as an installation</td></tr>
            <tr><td><code>channel</code></td><td>The install path (required): <code>wizard</code> (the setup wizard in a browser), <code>kickstart</code> (the wizard driven by kickstart.ini), <code>cli</code> (the kickstarter, <code>exp:install</code>), <code>installer</code> (the Exponential Installer), <code>basic</code> (the Exponential Basic installer), <code>xne</code>, <code>cjw</code> (the CJW multisite installer)</td></tr>
            <tr><td><code>internal</code></td><td><code>true</code> for our own automation (<code>EXP_TELEMETRY_CHANNEL_INTERNAL=1</code>): counted on its own line, never in the public figures</td></tr>
            <tr><td><code>exponential</code></td><td>The Exponential version, e.g. <code>6.0.15</code>; for an upgrade the version after it (required)</td></tr>
            <tr><td><code>upgrade_from</code></td><td>Only with <code>type</code> upgrade: the version before</td></tr>
            <tr><td><code>php</code>, <code>db</code></td><td>PHP major.minor, the database type</td></tr>
            <tr><td><code>reinstall</code></td><td><code>true</code> for a re-installation</td></tr>
            <tr><td><code>via</code></td><td><code>server</code> or <code>browser</code> (required)</td></tr>
            <tr><td><code>events</code></td><td>1 to 24 of: <code>start</code>, <code>view.&lt;Step&gt;</code> (a page shown), <code>done.&lt;Step&gt;</code> (a page answered), <code>auto.&lt;Step&gt;</code> (passed without a page), <code>result.success</code>, <code>result.failure</code>; an upgrade only <code>start</code> and the result (required)</td></tr>
        </tbody>
    </table>
    <p>Example, the kickstarter's result:</p>
    <pre>{"kind":"run","schema":2,"run_id":"9f0c4e1a2b3c4d5e6f708192a3b4c5d6","type":"install","channel":"cli",
 "internal":false,"exponential":"6.0.15","php":"8.5","db":"mysqli","reinstall":false,"via":"server",
 "events":["auto.Welcome","auto.CreateSites","auto.Final","result.success"]}</pre>

    <h2>Counted once</h2>
    <p>The setup wizard reports each page from its server and from the browser; the command line and the installers report
        their start and their result. Every report of a run lands on the same row. An installer that runs the kernel's
        installer or <code>exp:upgrade</code> passes <code>EXP_TELEMETRY_CHANNEL</code> and <code>EXP_TELEMETRY_RUN</code>,
        and the kernel reports in its channel under its run id.</p>

    <h2>Privacy and opt-out</h2>
    <p>No address, host name, path, site name, user name, e-mail or password is sent or stored; the host counts requests with
        a daily-salted hash whose salt is deleted after 30 days. Per-run rows are kept 3 years, then only daily and monthly
        totals. An installation turns the reports off with <code>[SetupSettings] Telemetry=disabled</code> in
        <code>settings/override/site.ini.append.php</code>, <code>EXP_SETUP_TELEMETRY=0</code> or <code>DO_NOT_TRACK=1</code>;
        the administration's Setup &gt; Telemetry page shows what is sent and switches it.</p>
</div>
</body>
</html>
