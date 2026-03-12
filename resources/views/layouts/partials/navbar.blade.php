<nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
        </li>
        <li class="nav-item  d-none d-sm-inline-block">
            <a class="nav-link" data-widget="fullscreen" href="#" role="button">
                <i class="fas fa-expand-arrows-alt"></i>
            </a>
        </li>
        <!-- <li class="nav-item  d-none d-sm-inline-block">
            <a class="nav-link" data-widget="control-sidebar" data-slide="true" href="#" role="button">
                <i class="fas fa-th-large"></i>
            </a>
        </li> -->
    </ul>

    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">
        <!-- Navbar Search -->
        <!-- <li class="nav-item">
            <a class="nav-link" data-widget="navbar-search" href="#" role="button">
                <i class="fas fa-search"></i>
            </a>
            <div class="navbar-search-block">
                <form class="form-inline">
                    <div class="input-group input-group-sm">
                        <input class="form-control form-control-navbar" type="search" placeholder="Search" aria-label="Search">
                        <div class="input-group-append">
                            <button class="btn btn-navbar" type="submit">
                                <i class="fas fa-search"></i>
                            </button>
                            <button class="btn btn-navbar" type="button" data-widget="navbar-search">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </li>  -->

        <!-- Notifications Dropdown Menu -->
        <!-- <li class="nav-item dropdown">
            <a class="nav-link" data-toggle="dropdown" href="#">
                <i class="far fa-bell"></i>
                <span class="badge badge-warning navbar-badge">15</span>
            </a>
            <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                <span class="dropdown-item dropdown-header">15 Notifications</span>
                <div class="dropdown-divider"></div>
                <a href="#" class="dropdown-item">
                    <i class="fas fa-envelope mr-2"></i> 4 new messages
                    <span class="float-right text-muted text-sm">3 mins</span>
                </a>
                <div class="dropdown-divider"></div>
                <a href="#" class="dropdown-item">
                    <i class="fas fa-users mr-2"></i> 8 friend requests
                    <span class="float-right text-muted text-sm">12 hours</span>
                </a>
                <div class="dropdown-divider"></div>
                <a href="#" class="dropdown-item">
                    <i class="fas fa-file mr-2"></i> 3 new reports
                    <span class="float-right text-muted text-sm">2 days</span>
                </a>
                <div class="dropdown-divider"></div>
                <a href="#" class="dropdown-item dropdown-footer">See All Notifications</a>
            </div>
        </li> -->
        <li class="nav-item">
            <span class="nav-link text-bold text-lg">
                Balance : Rp {{ $saldo }}
            </span>
        </li>
        <li class="nav-item">
            <div class="nav-link p-0">
                <select name="client_id" class="form-control select2" required onchange="changeCustomer(this)">
                    <option value="">-- select option --</option>
                    @foreach($select_clients as $comb)
                    <option value="{{ $comb->id }}" {{ session('client_selected') == $comb->id ? 'selected' : '' }}>
                        {{ $comb->name }}
                    </option>
                    @endforeach
                </select>
            </div>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="{{ route('logout.perform') }}" role="button" data-toggle="tooltip" data-placement="top" title="Logout">
                <i class="fas fa fa-sign-out-alt"></i>
            </a>
        </li>
        <!-- <li class="nav-item d-none d-sm-inline-block">
            <a class="nav-link" href="{{ route('users.show', $logged_user_id) }}" role="button">
                {{$logged_role_name}} | <b> {{$logged_name}}&nbsp;<i class="fa-solid fa-user"></i> </b>
            </a>
        </li>
        <li class="nav-item d-none d-sm-inline-block">
            <a class="nav-link" href="{{ route('logout.perform') }}" role="button">
                <b> Keluar &nbsp;<i class="fa-solid fa-power-off"></i> </b>
            </a>
        </li> -->
    </ul>
</nav>
<script>
    function changeCustomer(that) {
        const selected = that.value || null;
        fetch("{{ route('change.client') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    client_id: selected
                })
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'success') {
                    location.reload(); // reload biar session bisa digunakan
                } else {
                    alert(data.message || 'Failed to change client.');
                }
            }).catch(error => {
                console.error('Error:', error);
                alert('Error occurred.');
            });

    }
</script>