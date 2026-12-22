<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/../config.php';

$loginError = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['admin_login'])) {
    $u = trim($_POST['username'] ?? '');
    $p = (string) ($_POST['password'] ?? '');
    if ($u === APPLY_ADMIN_USER && $p === APPLY_ADMIN_PASS) {
        $_SESSION['apply_admin_auth'] = true;
        header('Location: index.php');
        exit;
    }
    $loginError = 'Invalid username or password.';
}

if (isAdminLoggedIn()) {
    $search = trim($_GET['search'] ?? '');
    $sql = "SELECT * FROM `applications`";
    $params = [];

    if ($search !== '') {
        $sql .= " WHERE full_name LIKE ? OR mobile LIKE ? OR email LIKE ? OR aadhar_no LIKE ? OR pan_no LIKE ? OR passport_no LIKE ?";
        $like = '%' . $search . '%';
        $params = [$like, $like, $like, $like, $like, $like];
    }

    $sql .= " ORDER BY id DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $rows = $stmt->fetchAll();

    // CSV Export
    if (isset($_GET['export']) && $_GET['export'] === 'csv') {
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="applications_' . date('Y-m-d_His') . '.csv"');
        $out = fopen('php://output', 'w');
        if (!empty($rows)) {
            fputcsv($out, array_keys($rows[0]));
            foreach ($rows as $r) {
                fputcsv($out, $r);
            }
        }
        fclose($out);
        exit;
    }

    $totalCount = (int) $pdo->query("SELECT COUNT(*) FROM `applications`")->fetchColumn();
    $todayCount = (int) $pdo->query("SELECT COUNT(*) FROM `applications` WHERE DATE(created_at) = CURDATE()")->fetchColumn();
}
?>
<!doctype html>
<html lang="en-IN">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Applications Admin | iWebs Technology</title>
    <link rel="icon" type="image/png" href="../assets/logo.png" />
    <style>
      @import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap');
      :root {
        --ink: #132018;
        --muted: #627068;
        --green: #3c9d18;
        --green-dark: #176a18;
        --soft: #f1f7ee;
        --line: #dfe9dc;
      }
      * { box-sizing: border-box; }
      body { margin: 0; font-family: 'DM Sans', sans-serif; background: #f6faf5; color: var(--ink); }
      h1, h2, h3 { font-family: 'Manrope', sans-serif; margin-top: 0; }
      .topbar {
        background: #fff;
        border-bottom: 1px solid var(--line);
        padding: 14px 24px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        position: sticky;
        top: 0;
        z-index: 20;
      }
      .topbar-left { display: flex; align-items: center; gap: 16px; }
      .topbar-left img { width: 145px; }
      .topbar-title { font-weight: 800; font-size: 16px; color: var(--green-dark); }
      .btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 9px 16px;
        border-radius: 9px;
        border: 1px solid var(--line);
        background: #fff;
        color: var(--ink);
        font-weight: 700;
        font-size: 14px;
        text-decoration: none;
        cursor: pointer;
      }
      .btn-primary {
        background: linear-gradient(135deg, var(--green-dark), var(--green));
        border-color: transparent;
        color: #fff;
      }
      .btn-sm { padding: 6px 12px; font-size: 13px; border-radius: 7px; }
      .login-wrap {
        min-height: 100vh;
        display: grid;
        place-items: center;
        padding: 20px;
      }
      .login-card {
        width: min(420px, 100%);
        background: #fff;
        border: 1px solid var(--line);
        border-radius: 18px;
        padding: 32px;
        box-shadow: 0 20px 50px rgba(23, 34, 27, 0.08);
      }
      .login-card img { width: 160px; margin-bottom: 20px; }
      .field { margin-bottom: 16px; }
      .field label { display: block; font-size: 13.5px; font-weight: 700; margin-bottom: 6px; }
      .field input {
        width: 100%;
        padding: 11px 14px;
        border: 1px solid var(--line);
        border-radius: 10px;
        font: inherit;
        outline: none;
      }
      .field input:focus { border-color: var(--green); }
      .err-box {
        background: #fef2f2;
        border: 1px solid #fecaca;
        color: #b91c1c;
        padding: 10px 14px;
        border-radius: 9px;
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 16px;
      }
      .container { width: min(1320px, calc(100% - 32px)); margin: 28px auto 60px; }
      .stats-row { display: flex; gap: 16px; flex-wrap: wrap; margin-bottom: 22px; }
      .stat-card {
        background: #fff;
        border: 1px solid var(--line);
        border-radius: 14px;
        padding: 16px 22px;
        min-width: 180px;
      }
      .stat-card strong { display: block; font-family: 'Manrope', sans-serif; font-size: 26px; color: var(--green-dark); }
      .stat-card span { font-size: 13px; color: var(--muted); font-weight: 600; }
      .toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 18px;
      }
      .search-form { display: flex; gap: 8px; flex: 1 1 320px; max-width: 480px; }
      .search-form input {
        flex: 1;
        padding: 10px 14px;
        border: 1px solid var(--line);
        border-radius: 10px;
        font: inherit;
        background: #fff;
      }
      .table-card {
        background: #fff;
        border: 1px solid var(--line);
        border-radius: 16px;
        overflow: hidden;
      }
      .table-scroll { overflow-x: auto; }
      table { width: 100%; border-collapse: collapse; min-width: 980px; }
      th {
        background: var(--soft);
        text-align: left;
        padding: 13px 14px;
        font-size: 12.5px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: var(--green-dark);
        border-bottom: 1px solid var(--line);
      }
      td {
        padding: 12px 14px;
        border-bottom: 1px solid #edf2eb;
        font-size: 14px;
        vertical-align: middle;
      }
      tr:hover td { background: #fafdf9; }
      .thumb {
        width: 40px;
        height: 40px;
        border-radius: 8px;
        object-fit: cover;
        border: 1px solid var(--line);
      }
      .empty-td { text-align: center; padding: 40px; color: var(--muted); }
      .modal {
        position: fixed;
        inset: 0;
        background: rgba(14, 29, 19, 0.7);
        display: none;
        align-items: center;
        justify-content: center;
        padding: 20px;
        z-index: 100;
      }
      .modal.open { display: flex; }
      .modal-box {
        width: min(880px, 100%);
        max-height: 90vh;
        background: #fff;
        border-radius: 18px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
      }
      .modal-head {
        padding: 16px 22px;
        background: var(--soft);
        border-bottom: 1px solid var(--line);
        display: flex;
        align-items: center;
        justify-content: space-between;
      }
      .modal-head h3 { margin: 0; font-size: 18px; }
      .modal-body { padding: 22px; overflow-y: auto; }
      .detail-section { margin-bottom: 22px; }
      .detail-section h4 {
        font-size: 13px;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: var(--green-dark);
        margin: 0 0 10px;
        padding-bottom: 6px;
        border-bottom: 1px solid var(--line);
      }
      .detail-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
        gap: 12px;
      }
      .kv { background: #fbfdf9; border: 1px solid #edf2eb; border-radius: 9px; padding: 10px 12px; }
      .kv span { display: block; font-size: 11.5px; color: var(--muted); font-weight: 700; margin-bottom: 3px; }
      .kv strong { font-size: 14px; color: var(--ink); word-break: break-word; }
      .media-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 14px; }
      .media-card { border: 1px solid var(--line); border-radius: 10px; padding: 10px; text-align: center; }
      .media-card img { max-height: 150px; margin: 0 auto 8px; border-radius: 6px; }
    </style>
  </head>
  <body>
    <?php if (!isAdminLoggedIn()): ?>
      <div class="login-wrap">
        <form class="login-card" method="POST">
          <img src="../assets/logo.png" alt="iWebs Technology" />
          <h2>Apply Now — Admin Login</h2>
          <?php if ($loginError !== ''): ?>
            <div class="err-box"><?= htmlspecialchars($loginError) ?></div>
          <?php endif; ?>
          <div class="field">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" required autofocus />
          </div>
          <div class="field">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required />
          </div>
          <button class="btn btn-primary" type="submit" name="admin_login" style="width:100%; justify-content:center;">
            Sign In
          </button>
        </form>
      </div>
    <?php else: ?>
      <header class="topbar">
        <div class="topbar-left">
          <img src="../assets/logo.png" alt="iWebs Technology" />
          <span class="topbar-title">Applications Admin Panel</span>
        </div>
        <div style="display:flex; gap:10px; align-items:center;">
          <a class="btn" href="../" target="_blank">Open Form &#8599;</a>
          <a class="btn" href="logout.php">Logout</a>
        </div>
      </header>

      <main class="container">
        <div class="stats-row">
          <div class="stat-card">
            <strong><?= $totalCount ?></strong>
            <span>Total Applications</span>
          </div>
          <div class="stat-card">
            <strong><?= $todayCount ?></strong>
            <span>Received Today</span>
          </div>
        </div>

        <div class="toolbar">
          <form class="search-form" method="GET">
            <input
              type="search"
              name="search"
              value="<?= htmlspecialchars($search) ?>"
              placeholder="Search by Name, Mobile, Email, Aadhar, PAN, Passport..."
            />
            <button class="btn btn-primary" type="submit">Search</button>
            <?php if ($search !== ''): ?>
              <a class="btn" href="index.php">Reset</a>
            <?php endif; ?>
          </form>

          <a class="btn" href="?export=csv<?= $search !== '' ? '&search=' . urlencode($search) : '' ?>">
            Export CSV
          </a>
        </div>

        <div class="table-card">
          <div class="table-scroll">
            <table>
              <thead>
                <tr>
                  <th>ID</th>
                  <th>Photo</th>
                  <th>Name</th>
                  <th>Mobile</th>
                  <th>Email</th>
                  <th>Aadhar</th>
                  <th>PAN</th>
                  <th>Passport</th>
                  <th>Submitted</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                <?php if (empty($rows)): ?>
                  <tr><td colspan="10" class="empty-td">No applications found.</td></tr>
                <?php else: ?>
                  <?php foreach ($rows as $row): ?>
                    <tr>
                      <td>#<?= (int) $row['id'] ?></td>
                      <td>
                        <?php if (!empty($row['passport_photo_path'])): ?>
                          <img class="thumb" src="../<?= htmlspecialchars($row['passport_photo_path']) ?>" alt="Photo" />
                        <?php else: ?>
                          —
                        <?php endif; ?>
                      </td>
                      <td><strong><?= htmlspecialchars($row['full_name']) ?></strong></td>
                      <td><?= htmlspecialchars($row['mobile']) ?></td>
                      <td><?= htmlspecialchars($row['email']) ?></td>
                      <td><?= htmlspecialchars($row['aadhar_no']) ?></td>
                      <td><?= htmlspecialchars($row['pan_no']) ?></td>
                      <td><?= htmlspecialchars($row['passport_no'] ?: '—') ?></td>
                      <td><?= htmlspecialchars(date('d M Y, h:i A', strtotime($row['created_at']))) ?></td>
                      <td style="white-space:nowrap;">
                        <a
                          class="btn btn-primary btn-sm"
                          href="export_word.php?id=<?= (int) $row['id'] ?>&view=1"
                          target="_blank"
                        >
                          View Word
                        </a>
                        <a
                          class="btn btn-sm"
                          href="edit.php?id=<?= (int) $row['id'] ?>"
                        >
                          Edit
                        </a>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </main>

      <div class="modal" id="detailModal">
        <div class="modal-box">
          <div class="modal-head">
            <h3 id="modalTitle">Application Details</h3>
            <div style="display:flex; gap:8px; align-items:center;">
              <a class="btn btn-sm" id="modalViewWordBtn" href="#" target="_blank">View Word</a>
              <a class="btn btn-primary btn-sm" id="modalWordBtn" href="#">Download Word (.doc)</a>
              <button class="btn btn-sm" type="button" id="closeModalBtn">&times; Close</button>
            </div>
          </div>
          <div class="modal-body" id="modalBody"></div>
        </div>
      </div>

      <script>
        const modal = document.getElementById('detailModal');
        const modalTitle = document.getElementById('modalTitle');
        const modalBody = document.getElementById('modalBody');
        const closeModalBtn = document.getElementById('closeModalBtn');

        function esc(v) {
          const d = document.createElement('div');
          d.textContent = v || '—';
          return d.innerHTML;
        }

        function kv(label, val) {
          return `<div class="kv"><span>${label}</span><strong>${esc(val)}</strong></div>`;
        }

        document.addEventListener('click', (e) => {
          const btn = e.target.closest('.view-btn');
          if (!btn) return;
          const r = JSON.parse(btn.dataset.record);
          modalTitle.textContent = `#${r.id} — ${r.full_name}`;
          document.getElementById('modalViewWordBtn').href = `export_word.php?id=${r.id}&view=1`;
          document.getElementById('modalWordBtn').href = `export_word.php?id=${r.id}`;

          const mapHtml = r.location_map
            ? `<a href="${esc(r.location_map)}" target="_blank" rel="noreferrer" style="color:#176a18;font-weight:700;">Open Map &#8599;</a>`
            : '—';

          const mediaItems = [
            { label: 'Passport Size Photo', path: r.passport_photo_path },
            { label: 'Full Size Photo', path: r.full_size_photo_path },
            { label: 'QR Code', path: r.qr_code_path },
          ]
            .filter((m) => m.path)
            .map(
              (m) => `
                <div class="media-card">
                  <a href="../${esc(m.path)}" target="_blank" rel="noreferrer">
                    <img src="../${esc(m.path)}" alt="${m.label}" />
                  </a>
                  <div style="font-size:12.5px;font-weight:700;">${m.label}</div>
                </div>`
            )
            .join('');

          let certsHtml = '';
          try {
            const certs = r.other_certifications ? JSON.parse(r.other_certifications) : [];
            if (Array.isArray(certs) && certs.length > 0) {
              certsHtml = certs
                .map((c, i) => kv(`Certification ${i + 1}`, `${c.course || '—'} - ${c.institute || '—'} (${c.year || '—'})`))
                .join('');
            }
          } catch (_) {}

          let profHtml = '';
          try {
            const profs = r.professional_qualification ? JSON.parse(r.professional_qualification) : null;
            if (Array.isArray(profs) && profs.length > 0) {
              profHtml = profs
                .map((p, i) =>
                  kv(
                    `Experience ${i + 1}`,
                    `${p.company || '—'} | ${p.role || '—'} (${p.date_from || '—'} to ${p.date_to || '—'}) | Salary: ${p.salary || '—'} | Proof: ${p.proof || '—'}`
                  )
                )
                .join('');
            } else {
              profHtml = kv('Professional Qualification', r.professional_qualification);
            }
          } catch (_) {
            profHtml = kv('Professional Qualification', r.professional_qualification);
          }

          modalBody.innerHTML = `
            <div class="detail-section">
              <h4>Personal Details</h4>
              <div class="detail-grid">
                ${kv('Name', r.full_name)}
                ${kv("Father's Name", r.father_name)}
                ${kv("Mother's Name", r.mother_name)}
                ${kv('DOB', r.dob)}
                ${kv('Mobile', r.mobile)}
                ${kv('Email', r.email)}
                ${kv('Ref. Mobile 1', r.ref_mobile_1)}
                ${kv('Ref. Mobile 2', r.ref_mobile_2)}
                ${kv('Address', r.address)}
              </div>
            </div>
            <div class="detail-section">
              <h4>Educational &amp; Professional Qualification</h4>
              <div class="detail-grid">
                ${kv('Xth', `${r.edu_10_board || '—'} (${r.edu_10_year || '—'})`)}
                ${kv('XII', `${r.edu_12_board || '—'} (${r.edu_12_year || '—'})`)}
                ${kv('Graduation', `${r.edu_grad_degree || '—'} - ${r.edu_grad_college || '—'} (${r.edu_grad_year || '—'})`)}
                ${kv('Post Graduation', `${r.edu_pg_degree || '—'} - ${r.edu_pg_college || '—'} (${r.edu_pg_year || '—'})`)}
                ${certsHtml}
                ${profHtml}
              </div>
            </div>
            <div class="detail-section">
              <h4>KYC &amp; Identity</h4>
              <div class="detail-grid">
                ${kv('Aadhar Number', r.aadhar_no)}
                ${kv('PAN Number', r.pan_no)}
                ${kv('Voter ID', r.voter_id)}
                ${kv('Passport Number', r.passport_no)}
              </div>
            </div>
            <div class="detail-section">
              <h4>Account Details &amp; Location</h4>
              <div class="detail-grid">
                ${kv('Account No', r.account_no)}
                ${kv('Account Name', r.account_name)}
                ${kv('Account Type', r.account_type)}
                ${kv('Bank Name', r.bank_name)}
                ${kv('Bank Branch', r.bank_branch)}
                ${kv('IFSC Code', r.ifsc_code)}
                <div class="kv"><span>Location Map</span><strong>${mapHtml}</strong></div>
              </div>
            </div>
            ${mediaItems ? `<div class="detail-section"><h4>Uploaded Photos &amp; QR</h4><div class="media-grid">${mediaItems}</div></div>` : ''}
          `;

          modal.classList.add('open');
        });

        closeModalBtn.addEventListener('click', () => modal.classList.remove('open'));
        modal.addEventListener('click', (e) => {
          if (e.target === modal) modal.classList.remove('open');
        });
      </script>
    <?php endif; ?>
  </body>
</html>
