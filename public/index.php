<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Mail-Loader Pro</title>
  <meta name="description" content="Professional email delivery dashboard powered by PHPMailer.">
  <link rel="stylesheet" href="/assets/css/app.css">
</head>
<body>
  <div class="app-shell">
    <aside class="sidebar">
      <div class="brand">
        <div class="brand-mark">ML</div>
        <div><strong>Mail-Loader</strong><span>PRO</span></div>
      </div>
      <nav>
        <a class="active" href="#compose">Compose</a>
        <a href="#recipients">Recipients</a>
        <a href="#attachments">Attachments</a>
      </nav>
      <div class="sidebar-note">SMTP delivery<br>PHPMailer engine</div>
    </aside>

    <main class="main">
      <header class="topbar">
        <div>
          <p class="eyebrow">EMAIL DELIVERY</p>
          <h1>Mail-Loader Pro</h1>
          <p class="muted">Create, target and deliver professional email campaigns.</p>
        </div>
        <div class="status"><i></i> SMTP Ready</div>
      </header>

      <section class="workspace">
        <form id="mailForm" enctype="multipart/form-data">
          <section class="card" id="recipients">
            <div class="card-head"><div><h2>Recipients</h2><p>Choose who should receive this message.</p></div></div>
            <div class="mode-grid">
              <label class="mode active"><input type="radio" name="mode" value="selected" checked><span>Selected emails</span><small>Enter recipients manually.</small></label>
              <label class="mode"><input type="radio" name="mode" value="bulk"><span>Bulk list</span><small>Import a CSV or TXT recipient list.</small></label>
            </div>
            <div id="selectedBox" class="field">
              <label for="emails">Email addresses</label>
              <textarea id="emails" name="emails" rows="4" placeholder="john@example.com, jane@example.com"></textarea>
              <small>Separate addresses with commas, spaces or new lines.</small>
            </div>
            <div id="bulkBox" class="field hidden">
              <label for="recipientFile">Recipient file</label>
              <input id="recipientFile" name="recipient_file" type="file" accept=".csv,.txt">
              <small>CSV may contain an email column. TXT can contain one or more addresses per line.</small>
            </div>
          </section>

          <section class="card" id="compose">
            <div class="card-head"><div><h2>Compose message</h2><p>Build the email you want your recipients to receive.</p></div></div>
            <div class="field"><label for="subject">Subject</label><input id="subject" name="subject" required maxlength="200" placeholder="Your message subject"></div>
            <div class="field"><label for="body">Message</label><textarea id="body" name="body" rows="12" required placeholder="Write your message here..."></textarea></div>
            <div class="field-row">
              <div class="field"><label for="fromName">Sender name</label><input id="fromName" name="from_name" placeholder="Mail-Loader Pro"></div>
              <div class="field"><label for="replyTo">Reply-to <span class="optional">optional</span></label><input id="replyTo" name="reply_to" type="email" placeholder="reply@example.com"></div>
            </div>
          </section>

          <section class="card" id="attachments">
            <div class="card-head"><div><h2>Attachments</h2><p>Add one or more files to the message.</p></div></div>
            <label class="dropzone" for="attachmentsInput">
              <input id="attachmentsInput" name="attachments[]" type="file" multiple>
              <strong>Drop files here or browse</strong>
              <span>Multiple attachments supported.</span>
            </label>
            <div id="fileList" class="file-list"></div>
          </section>

          <div class="action-bar">
            <div><strong id="recipientCount">0</strong> recipients selected</div>
            <button class="primary" type="submit"><span>Send email</span><span class="arrow">→</span></button>
          </div>
        </form>

        <aside class="preview card">
          <div class="card-head"><div><h2>Delivery preview</h2><p>Review before sending.</p></div></div>
          <div class="preview-window">
            <div class="mail-meta"><div class="avatar">ML</div><div><strong id="previewFrom">Mail-Loader Pro</strong><span id="previewReply">SMTP sender</span></div></div>
            <h3 id="previewSubject">Your message subject</h3>
            <div id="previewBody" class="preview-body">Your email content will appear here.</div>
          </div>
          <div id="result" class="result hidden"></div>
        </aside>
      </section>
    </main>
  </div>
  <script src="/assets/js/app.js"></script>
</body>
</html>
