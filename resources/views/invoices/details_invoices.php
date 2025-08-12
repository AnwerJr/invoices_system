<!-- روابط CSS الأساسية -->
<link href="assets/plugins/prism/prism.css" rel="stylesheet">
<link href="assets/plugins/perfect-scrollbar/p-scrollbar.css" rel="stylesheet">
<link href="assets/plugins/sidebar/sidebar.css" rel="stylesheet">
<link href="assets/plugins/bootstrap/css/bootstrap.min.css" rel="stylesheet">
<link href="assets/css/style.css" rel="stylesheet">

<!-- بداية محتوى التابات -->
<div class="main-content">
  <div class="container">

    <!-- العنوان -->
    <div class="page-header">
      <h1 class="page-title">Tabs Example</h1>
    </div>

    <!-- التابات -->
    <div class="card">
      <div class="tab-menu-heading">
        <div class="tabs-menu1">
          <ul class="nav panel-tabs main-nav-line">
            <li><a href="#tab1" class="nav-link active" data-bs-toggle="tab">Tab 01</a></li>
            <li><a href="#tab2" class="nav-link" data-bs-toggle="tab">Tab 02</a></li>
            <li><a href="#tab3" class="nav-link" data-bs-toggle="tab">Tab 03</a></li>
          </ul>
        </div>
      </div>
      <div class="panel-body tabs-menu-body main-content-body-right border">
        <div class="tab-content">
          <div class="tab-pane active" id="tab1">
            <p>محتوى التاب الأول</p>
          </div>
          <div class="tab-pane" id="tab2">
            <p>محتوى التاب الثاني</p>
          </div>
          <div class="tab-pane" id="tab3">
            <p>محتوى التاب الثالث</p>
          </div>
        </div>
      </div>
    </div>

    <!-- كود المثال (للعرض فقط) -->
    <figure class="highlight clip-widget" id="tabs">
      <pre><code class="language-markup">
<div class="tab-menu-heading">
  <div class="tabs-menu1">
    <ul class="nav panel-tabs main-nav-line">
      <li><a href="#tab1" class="nav-link active" data-bs-toggle="tab">Tab 01</a></li>
      <li><a href="#tab2" class="nav-link" data-bs-toggle="tab">Tab 02</a></li>
      <li><a href="#tab3" class="nav-link" data-bs-toggle="tab">Tab 03</a></li>
    </ul>
  </div>
</div>
<div class="panel-body tabs-menu-body main-content-body-right border">
  <div class="tab-content">
    <div class="tab-pane active" id="tab1">
      محتوى التاب 1
    </div>
    <div class="tab-pane" id="tab2">
      محتوى التاب 2
    </div>
    <div class="tab-pane" id="tab3">
      محتوى التاب 3
    </div>
  </div>
</div>
      </code></pre>
      <div class="clipboard-icon" data-clipboard-target="#tabs">
        <i class="las la-clipboard"></i>
      </div>
    </figure>

  </div>
</div>

<!-- روابط JavaScript -->
<script src="assets/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="assets/plugins/perfect-scrollbar/perfect-scrollbar.min.js"></script>
<script src="assets/plugins/sidebar/sidebar.js"></script>
<script src="assets/plugins/prism/prism.js"></script>
<script src="assets/js/custom.js"></script>