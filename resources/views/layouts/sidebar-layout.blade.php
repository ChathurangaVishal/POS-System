{{-- @if (Auth::user()->is_role == 0) --}}
@if (Auth::guard('web')->check() && Auth::guard('web')->user()->is_role == 0)
<nav class="sidebar sidebar-offcanvas" id="sidebar">
    <ul class="nav">
      <li class="nav-item">
        <a class="nav-link" href="{{ route('superadmin.dashboard') }}">
          <i class="icon-grid menu-icon"></i>
          <span class="menu-title">Dashboard</span>
        </a>
      </li>

      <li class="nav-item">
        <a class="nav-link" data-toggle="collapse" href="#icons" aria-expanded="false" aria-controls="icons">
          {{-- <i class="icon-contract menu-icon"></i> --}}<i class="bi bi-cart3 menu-icon"></i>
          <span class="menu-title">Selling</span>
          <i class="menu-arrow"></i>
        </a>
        <div class="collapse" id="icons">
          <ul class="nav flex-column sub-menu">
            <li class="nav-item"> <a class="nav-link" href="{{ route('pos')}}">POS</a></li>
            <li class="nav-item"> <a class="nav-link" href="{{ route('pos.history')}}">History</a></li>
          </ul>
        </div>
      </li>




      {{-- <li class="nav-item">
        <a class="nav-link" data-toggle="collapse" href="#error" aria-expanded="false" aria-controls="error">
          <i class="icon-ban menu-icon"></i>
          <span class="menu-title">Suppilier mange</span>
          <i class="menu-arrow"></i>
        </a>
        <div class="collapse" id="error">
          <ul class="nav flex-column sub-menu">
            <li class="nav-item"> <a class="nav-link" href="{{ route('sa.view.supplier') }}"> View </a></li>
            <li class="nav-item"> <a class="nav-link" href="{{ route('sa.add.supplier') }}"> Add </a></li>
            <li class="nav-item"> <a class="nav-link" href="{{ route('sa.update.supplier') }}"> Update </a></li>
            <li class="nav-item"> <a class="nav-link" href="{{ route('sa.view.supplier') }}"> Remove </a></li>
          </ul>
        </div>
      </li> --}}

      {{-- <li class="nav-item">
        <a class="nav-link" data-toggle="collapse" href="#charts" aria-expanded="false" aria-controls="charts">
          <i class="icon-bar-graph menu-icon"></i>####
          <i class="bi bi-truck menu-icon"></i>
          <span class="menu-title">Ordering Process</span>
          <i class="menu-arrow"></i>
        </a>
        <div class="collapse" id="charts">
          <ul class="nav flex-column sub-menu">
            <li class="nav-item"> <a class="nav-link" href="{{ route('sa.prepare.order')}}">Prepare Ordering</a></li>
            <li class="nav-item"> <a class="nav-link" href="{{ route('sa.order.history')}}">Order History</a></li>
            <li class="nav-item"> <a class="nav-link" href="{{ route('sa.update.order')}}">Update Order</a></li>#######
          </ul>
        </div>
      </li> --}}

      <li class="nav-item">
        <a class="nav-link" data-toggle="collapse" href="#tables" aria-expanded="false" aria-controls="tables">
          {{-- <i class="icon-grid-2 menu-icon"></i> --}}<i class="bi bi-grid-3x3-gap menu-icon"></i>
          <span class="menu-title">Items</span>
          <i class="menu-arrow"></i>
        </a>
        <div class="collapse" id="tables">
          <ul class="nav flex-column sub-menu">
            <li class="nav-item"> <a class="nav-link" href="{{ route('view.item')}}">View All </a></li>
            {{-- <li class="nav-item"> <a class="nav-link" href="{{ route('sa.add.item')}}">Add </a></li> --}}
            {{-- <li class="nav-item"> <a class="nav-link" href="{{ route('sa.update.item')}}">Update </a></li> --}}
            <li class="nav-item"> <a class="nav-link" href="{{ route('less.quentity') }}">Less Quentity </a></li>
            <li class="nav-item"> <a class="nav-link" href="{{ route('sa.bar.code') }}">BARCODE generate </a></li>
          </ul>
        </div>
      </li>

      <li class="nav-item">
        <a class="nav-link" data-toggle="collapse" href="#ui-basic-item" aria-expanded="false" aria-controls="ui-basic">
          {{-- <i class="icon-layout menu-icon"></i> --}}<i class="bi bi-person-fill-gear menu-icon"></i>
          <span class="menu-title">User Manage</span>
          <i class="menu-arrow"></i>
        </a>
        <div class="collapse" id="ui-basic-item">
          <ul class="nav flex-column sub-menu">
            <li class="nav-item"> <a class="nav-link" href="{{ route('view.customer') }}">Customer Manage</a></li>
            <li class="nav-item"> <a class="nav-link" href="{{ route('sa.view.cashier') }}">Cashier Manage</a></li>
            <li class="nav-item"> <a class="nav-link" href="{{ route('sa.view.supplier') }}">Supplier Manage</a></li>
          </ul>
        </div>
      </li>


      <li class="nav-item">
        <a class="nav-link" href="{{ route('help')}}">
          {{-- <i class="icon-paper menu-icon"></i> --}}<i class="bi bi-info-circle menu-icon"></i>
          <span class="menu-title">Help</span>
        </a>
      </li>
    </ul>
  </nav>



{{-- @elseif (Auth::user()->is_role == 1) --}}
@elseif (Auth::guard('web')->check() && Auth::guard('web')->user()->is_role == 1)
<nav class="sidebar sidebar-offcanvas" id="sidebar">
    <ul class="nav">
      <li class="nav-item">
        <a class="nav-link" href="{{ route('cashier.dashboard') }}">
          <i class="icon-grid menu-icon"></i>
          <span class="menu-title">Dashboard</span>
        </a>
      </li>

      <li class="nav-item">
        <a class="nav-link" data-toggle="collapse" href="#icons" aria-expanded="false" aria-controls="icons">
          {{-- <i class="icon-contract menu-icon"></i> --}}<i class="bi bi-cart3 menu-icon"></i>
          <span class="menu-title">Selling</span>
          <i class="menu-arrow"></i>
        </a>
        <div class="collapse" id="icons">
          <ul class="nav flex-column sub-menu">
            <li class="nav-item"> <a class="nav-link" href="{{ route('pos')}}">POS</a></li>
            <li class="nav-item"> <a class="nav-link" href="{{ route('pos.history')}}">History</a></li>
          </ul>
        </div>
      </li>



      <li class="nav-item">
        <a class="nav-link" data-toggle="collapse" href="#tables" aria-expanded="false" aria-controls="tables">
          {{-- <i class="icon-grid-2 menu-icon"></i> --}}<i class="bi bi-grid-3x3-gap menu-icon"></i>
          <span class="menu-title">Items</span>
          <i class="menu-arrow"></i>
        </a>
        <div class="collapse" id="tables">
          <ul class="nav flex-column sub-menu">
            <li class="nav-item"> <a class="nav-link" href="{{ route('view.item')}}">View All </a></li>
            <li class="nav-item"> <a class="nav-link" href="{{ route('less.quentity') }}">Less Quentity </a></li>
          </ul>
        </div>
      </li>

      <!--<li class="nav-item">
        <a class="nav-link" data-toggle="collapse" href="#auth" aria-expanded="false" aria-controls="auth">
          <i class="icon-head menu-icon"></i>
          <span class="menu-title">User Pages</span>
          <i class="menu-arrow"></i>
        </a>
        <div class="collapse" id="auth">
          <ul class="nav flex-column sub-menu">
            <li class="nav-item"> <a class="nav-link" href="pages/samples/login.html"> Login </a></li>
            <li class="nav-item"> <a class="nav-link" href="pages/samples/register.html"> Register </a></li>
          </ul>
        </div>
      </li>-->

      <li class="nav-item">
        <a class="nav-link" href="{{ route('view.customer')}}">
          {{-- <i class="icon-layout menu-icon"></i> --}}<i class="bi bi-person-fill-gear menu-icon"></i>
          <span class="menu-title">Customer manage</span>
          {{-- <i class="menu-arrow"></i> --}}
        </a>
      </li>

      <li class="nav-item">
        <a class="nav-link" href="{{ route('help')}}">
          {{-- <i class="icon-paper menu-icon"></i> --}}<i class="bi bi-info-circle menu-icon"></i>
          <span class="menu-title">Help</span>
        </a>
      </li>

    </ul>

  </nav>


{{-- @elseif (Auth::user()->is_role == 3) --}}
@elseif (Auth::guard('customer')->check())
<nav class="sidebar sidebar-offcanvas" id="sidebar">
    <ul class="nav">
      <li class="nav-item">
        <a class="nav-link" href="">
          <i class="icon-grid menu-icon"></i>
          <span class="menu-title">Dashboard</span>
        </a>
      </li>

      <li class="nav-item">
        <a class="nav-link" data-toggle="collapse" href="#ui-basic" aria-expanded="false" aria-controls="ui-basic">
          <i class="icon-layout menu-icon"></i>
          <span class="menu-title">wallet</span>
          <i class="menu-arrow"></i>
        </a>
        <div class="collapse" id="ui-basic">
          <ul class="nav flex-column sub-menu">
          <li class="nav-item"> <a class="nav-link" href="{{ route('customer.wallet')}}">wallet</a></li>
          <li class="nav-item"> <a class="nav-link" href="{{ route('customer.deposit')}}">Deposit</a></li>
          <li class="nav-item"> <a class="nav-link" href="{{ route('customer.bill.payment')}}">Bill Payment</a></li>
          <li class="nav-item"> <a class="nav-link" href="{{ route('customer.history')}}">History</a></li>

        </div>
      </li>

       <li class="nav-item">
        <a class="nav-link" href="{{ route('customer.help')}}">
          {{-- <i class="icon-paper menu-icon"></i> --}}<i class="bi bi-info-circle menu-icon"></i>
          <span class="menu-title">Help</span>
        </a>
      </li>

    </ul>
</nav>

{{-- @elseif (Auth::user()->is_role == 4) --}}
@elseif (Auth::guard('supplier')->check())

<nav class="sidebar sidebar-offcanvas" id="sidebar">
    <ul class="nav">
      <li class="nav-item">
        <a class="nav-link" href="{{ route('supplier.dashboard')}}">
          <i class="icon-grid menu-icon"></i>
          <span class="menu-title">Dashboard</span>
        </a>
      </li>




      {{-- <li class="nav-item">
        <a class="nav-link" data-toggle="collapse" href="#charts" aria-expanded="false" aria-controls="charts">
          <i class="icon-bar-graph menu-icon"></i>
          <span class="menu-title">Ordering Process</span>
          <i class="menu-arrow"></i>
        </a>
        <div class="collapse" id="charts">
          <ul class="nav flex-column sub-menu">
            <li class="nav-item"> <a class="nav-link" href="{{ route('supplier.manage.order') }}">Process Order</a></li>
            <li class="nav-item"> <a class="nav-link" href="{{ route('supplier.order.history') }}">History</a></li>
          </ul>
        </div>
      </li> --}}

      <li class="nav-item">
        <a class="nav-link" data-toggle="collapse" href="#tables" aria-expanded="false" aria-controls="tables">
          <i class="icon-grid-2 menu-icon"></i>
          <span class="menu-title">Items</span>
          <i class="menu-arrow"></i>
        </a>
        <div class="collapse" id="tables">
          <ul class="nav flex-column sub-menu">
            <li class="nav-item"> <a class="nav-link" href="{{ route('supplier.view.item') }}">View All </a></li>
            {{-- <li class="nav-item"> <a class="nav-link" href="{{ route('supplier.add.item') }}">Add </a></li>
            <li class="nav-item"> <a class="nav-link" href="{{ route('supplier.update.item') }}">Update </a></li>
            <li class="nav-item"> <a class="nav-link" href="{{ route('supplier.view.item') }}">Remove </a></li> --}}
            <li class="nav-item"> <a class="nav-link" href="{{ route('supplier.less.quantity') }}">Less Quentity </a></li>

          </ul>
        </div>
      </li>

      {{-- <li class="nav-item">
        <a class="nav-link" data-toggle="collapse" href="#icons" aria-expanded="false" aria-controls="icons">
          <i class="icon-contract menu-icon"></i>
          <span class="menu-title">Selling</span>
          <i class="menu-arrow"></i>
        </a>
        <div class="collapse" id="icons">
          <ul class="nav flex-column sub-menu">
            <li class="nav-item"> <a class="nav-link" href="pages/icons/mdi.html">POS</a></li>
            <li class="nav-item"> <a class="nav-link" href="pages/icons/mdi.html">History</a></li>
          </ul>
        </div>
      </li> --}}

      <li class="nav-item">
        <a class="nav-link" href="{{ route('supplier.help') }}">
          <i class="icon-paper menu-icon"></i>
          <span class="menu-title">Help</span>
        </a>
      </li>
    </ul>
  </nav>
@endif


