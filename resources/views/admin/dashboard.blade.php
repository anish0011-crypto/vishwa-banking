<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex, nofollow">
  <meta name="theme-color" content="#0a2540">
  <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
  <title>Admin Submissions | Vishwajeet Banking Point</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="{{ asset('css/style.css') }}?v={{ filemtime(public_path('css/style.css')) }}" rel="stylesheet">
</head>
<body class="admin-body">
  <header class="admin-topbar">
    <div class="container-fluid px-lg-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
      <div class="d-flex align-items-center gap-3">
        <span class="brand-logo mb-0"><img src="{{ asset('images/logo.png') }}" alt="Vishwajeet Banking Point"></span>
        <div>
          <div class="text-white fw-bold lh-sm">Vishwajeet Banking Point</div>
          <small class="text-green fw-semibold">Admin Panel &bull; Form Submissions</small>
        </div>
      </div>
      <div class="d-flex align-items-center gap-2">
        <a href="{{ route('home') }}" target="_blank" rel="noopener" class="btn btn-outline-light btn-sm">
          <i class="bi bi-box-arrow-up-right me-1"></i> Website
        </a>
        <form action="{{ route('admin.logout') }}" method="POST" class="m-0">
          @csrf
          <button type="submit" class="btn btn-accent btn-sm">
            <i class="bi bi-box-arrow-right me-1"></i> Logout
          </button>
        </form>
      </div>
    </div>
  </header>

  <main class="container-fluid px-lg-4 py-4">
    @if(session('status'))
      <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle me-1"></i> {{ session('status') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    @endif

    @if($errors->any())
      <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-triangle me-1"></i> {{ $errors->first() }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    @endif

    <!-- Form Summary Cards (Strictly the two forms) -->
    <div class="row g-3 mb-4">
      <div class="col-md-6">
        <a href="{{ route('admin.dashboard', ['tab' => 'contacts']) }}" class="admin-stat-card {{ $activeTab === 'contacts' ? 'is-active' : '' }}">
          <div class="admin-stat-icon"><i class="bi bi-envelope-paper"></i></div>
          <div class="flex-grow-1">
            <div class="text-muted small fw-semibold">Contact Us Enquiries</div>
            <div class="h3 mb-0 fw-bold">{{ $contactCount }}</div>
          </div>
          <span class="badge bg-success-subtle text-success-emphasis rounded-pill px-3 py-2">
            {{ $newContactCount }} New
          </span>
        </a>
      </div>
      <div class="col-md-6">
        <a href="{{ route('admin.dashboard', ['tab' => 'careers']) }}" class="admin-stat-card {{ $activeTab === 'careers' ? 'is-active' : '' }}">
          <div class="admin-stat-icon"><i class="bi bi-people"></i></div>
          <div class="flex-grow-1">
            <div class="text-muted small fw-semibold">Join Our Team Applications</div>
            <div class="h3 mb-0 fw-bold">{{ $careerCount }}</div>
          </div>
          <span class="badge bg-success-subtle text-success-emphasis rounded-pill px-3 py-2">
            {{ $newCareerCount }} New
          </span>
        </a>
      </div>
    </div>

    <!-- Switch Tabs & Search/Filter -->
    <div class="admin-panel-card">
      <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 pb-3 mb-3 border-bottom">
        <ul class="nav nav-pills gap-2">
          <li class="nav-item">
            <a class="nav-link {{ $activeTab === 'contacts' ? 'active' : '' }}" href="{{ route('admin.dashboard', ['tab' => 'contacts']) }}">
              <i class="bi bi-chat-left-text me-1"></i> Contact Enquiries ({{ $contactCount }})
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link {{ $activeTab === 'careers' ? 'active' : '' }}" href="{{ route('admin.dashboard', ['tab' => 'careers']) }}">
              <i class="bi bi-person-badge me-1"></i> Team Applications ({{ $careerCount }})
            </a>
          </li>
        </ul>

        <form action="{{ route('admin.dashboard') }}" method="GET" class="d-flex flex-wrap gap-2">
          <input type="hidden" name="tab" value="{{ $activeTab }}">
          <input type="search" class="form-control form-control-sm admin-search" name="q" value="{{ $search }}" placeholder="Search name, email, phone...">
          <select name="status" class="form-select form-select-sm admin-status-select">
            <option value="">All Status</option>
            @foreach(($activeTab === 'contacts' ? $contactStatuses : $careerStatuses) as $st)
              <option value="{{ $st }}" {{ $statusFilter === $st ? 'selected' : '' }}>{{ ucfirst($st) }}</option>
            @endforeach
          </select>
          <button type="submit" class="btn btn-accent btn-sm">Filter</button>
          @if($search !== '' || $statusFilter !== '')
            <a href="{{ route('admin.dashboard', ['tab' => $activeTab]) }}" class="btn btn-outline-secondary btn-sm">Reset</a>
          @endif
        </form>
      </div>

      @if($activeTab === 'contacts')
        <div class="table-responsive">
          <table class="table table-hover align-middle admin-table mb-0">
            <thead>
              <tr>
                <th>#</th>
                <th>Applicant</th>
                <th>Service</th>
                <th>Message</th>
                <th>Submitted</th>
                <th>Status</th>
                <th class="text-end">Action</th>
              </tr>
            </thead>
            <tbody>
              @forelse($contacts as $enquiry)
                <tr>
                  <td class="fw-bold text-muted">#{{ $enquiry->id }}</td>
                  <td>
                    <div class="fw-bold text-navy">{{ $enquiry->name }}</div>
                    @if(filled($enquiry->email))
                      <div class="small"><a href="mailto:{{ $enquiry->email }}">{{ $enquiry->email }}</a></div>
                    @endif
                    <div class="small"><a href="tel:+91{{ $enquiry->phone }}">{{ $enquiry->phone }}</a></div>
                  </td>
                  <td><span class="badge bg-light text-dark border">{{ $enquiry->service }}</span></td>
                  <td class="admin-msg-cell">{{ $enquiry->message }}</td>
                  <td class="small text-muted text-nowrap">
                    <div>{{ optional($enquiry->created_at)?->timezone('Asia/Kolkata')->format('d M Y') }}</div>
                    <div>{{ optional($enquiry->created_at)?->timezone('Asia/Kolkata')->format('h:i A') }}</div>
                    <div class="text-secondary">{{ $enquiry->ip_address }}</div>
                  </td>
                  <td>
                    <form action="{{ route('admin.contacts.status', $enquiry) }}" method="POST" class="d-inline">
                      @csrf
                      @method('PATCH')
                      <select name="status" class="form-select form-select-sm status-auto-submit" aria-label="Status for enquiry #{{ $enquiry->id }}">
                        @foreach($contactStatuses as $st)
                          <option value="{{ $st }}" {{ $enquiry->status === $st ? 'selected' : '' }}>{{ ucfirst($st) }}</option>
                        @endforeach
                      </select>
                    </form>
                  </td>
                  <td class="text-end">
                    <form action="{{ route('admin.contacts.destroy', $enquiry) }}" method="POST" class="d-inline" data-confirm="Delete contact enquiry #{{ $enquiry->id }}?">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn btn-outline-danger btn-sm" title="Delete">
                        <i class="bi bi-trash"></i>
                      </button>
                    </form>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="7" class="text-center py-5 text-muted">
                    <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                    No contact enquiries found.
                  </td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
        @if($contacts->hasPages())
          <div class="mt-3">{{ $contacts->links('pagination::bootstrap-5') }}</div>
        @endif
      @else
        <div class="table-responsive">
          <table class="table table-hover align-middle admin-table mb-0">
            <thead>
              <tr>
                <th>#</th>
                <th>Candidate</th>
                <th>Address &amp; Pin</th>
                <th>About Candidate</th>
                <th>Resume</th>
                <th>Submitted</th>
                <th>Status</th>
                <th class="text-end">Action</th>
              </tr>
            </thead>
            <tbody>
              @forelse($careers as $application)
                <tr>
                  <td class="fw-bold text-muted">#{{ $application->id }}</td>
                  <td>
                    <div class="fw-bold text-navy">{{ $application->name }}</div>
                    <div class="small"><a href="mailto:{{ $application->email }}">{{ $application->email }}</a></div>
                    <div class="small"><a href="tel:+91{{ $application->phone }}">{{ $application->phone }}</a></div>
                  </td>
                  <td class="small">
                    <div>{{ $application->address }}</div>
                    <span class="badge bg-light text-dark border mt-1">PIN: {{ $application->pin_code }}</span>
                  </td>
                  <td class="admin-msg-cell">{{ $application->about }}</td>
                  <td class="text-nowrap">
                    @php
                      $hasResume = filled($application->resume_path) && \Illuminate\Support\Facades\Storage::disk('local')->exists($application->resume_path);
                      $resumeExt = $hasResume ? strtoupper(pathinfo($application->resume_path, PATHINFO_EXTENSION)) : '';
                      $resumeSize = $hasResume ? \Illuminate\Support\Facades\Storage::disk('local')->size($application->resume_path) : 0;
                      $resumeSizeLabel = $resumeSize >= 1048576
                        ? number_format($resumeSize / 1048576, 2) . ' MB'
                        : max(1, (int) round($resumeSize / 1024)) . ' KB';
                    @endphp
                    @if($hasResume)
                      <div class="d-flex flex-wrap gap-1">
                        @if($resumeExt === 'PDF')
                          <a href="{{ route('admin.careers.resume', ['application' => $application, 'view' => 1]) }}" target="_blank" rel="noopener" class="btn btn-outline-primary btn-sm" title="Preview PDF">
                            <i class="bi bi-eye me-1"></i> View
                          </a>
                        @endif
                        <a href="{{ route('admin.careers.resume', $application) }}" class="btn btn-outline-success btn-sm" title="Download Resume">
                          <i class="bi bi-file-earmark-arrow-down me-1"></i> Download
                        </a>
                      </div>
                      <div class="small text-muted text-truncate admin-resume-name mt-1" title="{{ $application->resume_original_name ?: basename($application->resume_path) }}">
                        {{ $resumeExt }} &bull; {{ $resumeSizeLabel }}
                        @if(filled($application->resume_original_name))
                          &bull; {{ $application->resume_original_name }}
                        @endif
                      </div>
                    @else
                      <span class="text-muted small">Not uploaded</span>
                    @endif
                  </td>
                  <td class="small text-muted text-nowrap">
                    <div>{{ optional($application->created_at)?->timezone('Asia/Kolkata')->format('d M Y') }}</div>
                    <div>{{ optional($application->created_at)?->timezone('Asia/Kolkata')->format('h:i A') }}</div>
                    <div class="text-secondary">{{ $application->ip_address }}</div>
                  </td>
                  <td>
                    <form action="{{ route('admin.careers.status', $application) }}" method="POST" class="d-inline">
                      @csrf
                      @method('PATCH')
                      <select name="status" class="form-select form-select-sm status-auto-submit" aria-label="Status for application #{{ $application->id }}">
                        @foreach($careerStatuses as $st)
                          <option value="{{ $st }}" {{ $application->status === $st ? 'selected' : '' }}>{{ ucfirst($st) }}</option>
                        @endforeach
                      </select>
                    </form>
                  </td>
                  <td class="text-end">
                    <form action="{{ route('admin.careers.destroy', $application) }}" method="POST" class="d-inline" data-confirm="Delete application #{{ $application->id }} and its resume?">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn btn-outline-danger btn-sm" title="Delete">
                        <i class="bi bi-trash"></i>
                      </button>
                    </form>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="8" class="text-center py-5 text-muted">
                    <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                    No team applications found.
                  </td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
        @if($careers->hasPages())
          <div class="mt-3">{{ $careers->links('pagination::bootstrap-5') }}</div>
        @endif
      @endif
    </div>
  </main>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="{{ asset('js/admin.js') }}?v={{ filemtime(public_path('js/admin.js')) }}"></script>
</body>
</html>
