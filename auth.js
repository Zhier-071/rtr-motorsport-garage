// ============================================================
// RTR Motorsport Garage — Shared Auth & Config (auth.js)
// Replaces auth.php for static GitHub Pages hosting
// ============================================================

const RTR_CONFIG = {
  ORDS_BASE_URL: "https://apex.oracle.com/ords/2023665468/dashboard",

  // Mock credentials — replace with real APEX auth when ready
  USERS: {
    "senior.manager@rtr.com":   { password: "manager123",   role: "Senior Manager",   name: "Alex (Senior Manager)" },
    "workshop.manager@rtr.com": { password: "workshop123",  role: "Workshop Manager", name: "Marcus (Workshop Manager)" },
    "admin.officer@rtr.com":    { password: "officer123",   role: "Admin Officer",    name: "Sophia (Admin Officer)" },
    "admin.assistant@rtr.com":  { password: "assistant123", role: "Admin Assistant",  name: "David (Admin Assistant)" }
  },

  // Sidebar menu items & role permissions
  MENU: [
    { key: "dashboard", href: "AdminHome.html",        icon: "fas fa-home",           label: "Dashboard",      roles: ["Senior Manager","Workshop Manager","Admin Officer","Admin Assistant"] },
    { key: "customers", href: "AdminManageAccount.html", icon: "fas fa-users",        label: "Customers",      roles: ["Workshop Manager","Admin Officer","Admin Assistant"] },
    { key: "vehicles",  href: "AdminManageVehicle.html", icon: "fas fa-car",          label: "Vehicles",       roles: ["Workshop Manager","Admin Officer","Admin Assistant"] },
    { key: "jobcards",  href: "AdminJobCard.html",       icon: "fas fa-clipboard-list",label: "Record Cards",  roles: ["Workshop Manager","Admin Officer","Admin Assistant"] },
    { key: "services",  href: "AdminManageService.html", icon: "fas fa-wrench",       label: "Services",       roles: ["Senior Manager"] },
    { key: "parts",     href: "AdminManageproduct.html", icon: "fas fa-box",          label: "Parts Inventory",roles: ["Workshop Manager","Admin Officer","Admin Assistant"] },
    { key: "employees", href: "AdminManageEmployee.html",icon: "fas fa-user-cog",     label: "Employees",      roles: ["Senior Manager"] },
    { key: "track",     href: "AdminTrackorder.html",    icon: "fas fa-shipping-fast",label: "Track Services", roles: ["Workshop Manager","Admin Officer","Admin Assistant"] },
    { key: "reports",   href: "AdminGenerateSales.html", icon: "fas fa-chart-bar",    label: "Reports",        roles: ["Senior Manager"] }
  ]
};

// ============================================================
// Session helpers using localStorage
// ============================================================

function rtr_getSession() {
  try {
    const s = localStorage.getItem("rtr_session");
    return s ? JSON.parse(s) : null;
  } catch(e) { return null; }
}

function rtr_setSession(role, name, email) {
  localStorage.setItem("rtr_session", JSON.stringify({ role, name, email }));
}

function rtr_clearSession() {
  localStorage.removeItem("rtr_session");
}

// ============================================================
// Auth guard — call at the top of every protected page
// ============================================================

function rtr_requireAuth(allowedRoles) {
  const session = rtr_getSession();
  if (!session || !session.role) {
    window.location.href = "index.html";
    return null;
  }
  if (allowedRoles && !allowedRoles.includes(session.role)) {
    window.location.href = "AdminHome.html?access_denied=1";
    return null;
  }
  return session;
}

// ============================================================
// Sidebar renderer
// ============================================================

function rtr_renderSidebar(activePage) {
  const session = rtr_getSession();
  if (!session) return;

  const role = session.role;
  let html = `<nav class="sidebar" id="sidebar"><ul class="sidebar-menu">`;

  RTR_CONFIG.MENU.forEach(item => {
    if (item.roles.includes(role)) {
      const activeClass = item.key === activePage ? ' class="active"' : '';
      html += `<li><a href="${item.href}"${activeClass}><i class="${item.icon}"></i><span>${item.label}</span></a></li>`;
    }
  });

  html += `<li><a href="#" onclick="rtr_logout()"><i class="fas fa-sign-out-alt"></i><span>Logout</span></a></li>`;
  html += `</ul></nav>`;

  // Insert sidebar into page
  const target = document.getElementById("sidebar-placeholder");
  if (target) target.outerHTML = html;

  // Apply role class to body for CSS targeting
  document.body.classList.add("role-" + role.toLowerCase().replace(/\s+/g, '-'));
}

// ============================================================
// Logout
// ============================================================

function rtr_logout() {
  if (confirm("Are you sure you want to logout?")) {
    rtr_clearSession();
    window.location.href = "index.html";
  }
}
