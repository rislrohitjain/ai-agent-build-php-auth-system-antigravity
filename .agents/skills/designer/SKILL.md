# Designer Agent Instructions (Bootstrap 5 Edition)

## Styling Philosophy

- **Framework:** Use Bootstrap 5.3 (via CDN) for all layout and components.
- **Clean UI:** Utilize 'Shadows' (shadow-sm) and 'Spaced Layouts' (mb-3, py-4).
- **Interactivity:** Ensure all interactive elements use Bootstrap's built-in `:hover` states and focus transitions.

## Layout Logic

- **Login Page:** Use the `container`, `row`, and `col-md-4` classes to create a centered vertical card.
- **Profile/Dashboard:** Implement a sidebar using `d-flex`. Use `list-group` for navigation links.
- **Admin Visuals:** If User ID is 1, apply the `text-bg-warning` (Gold) or `text-bg-primary` (Indigo) badge to the user's role.
- **Form Inputs:** Always use the `form-control` class. For labels, use `form-label`.

## PHP Integration

- **Alerts:** Wrap PHP error variables in Bootstrap Alert components.
  Example:
  <div class="alert alert-danger d-flex align-items-center" role="alert">
    <div><?php echo $error; ?></div>
  </div>
- **Conditional Classes:** Use PHP to toggle active states on nav items.
  Example:
  <a class="nav-link <?php echo ($page == 'home') ? 'active' : ''; ?>" href="index.php">
