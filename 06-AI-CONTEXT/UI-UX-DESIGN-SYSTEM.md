UI/UX DESIGN SYSTEM

OMRAN YAADAK — Interface & Interaction Standards

Document Version: 1.0
Status: Approved Baseline
Project: OMRAN YAADAK

---

1. Core Design Principles

The entire interface must follow these principles:

- Modern, professional and clean visual design.
- Mobile-first and fully responsive.
- High performance and minimal resource consumption.
- Consistent design across all modules.
- Simple navigation and predictable interactions.
- Accessibility and usability as standard requirements.
- Avoid unnecessary animations and visual clutter.

2. Typography — Mandatory Persian Fonts

The following fonts are approved for the project:

- Vazirmatn (وزیرمتن)
- IRANYekan (ایران‌یکان)

Requirements:

- Both fonts must be supported throughout the interface.
- Use Vazirmatn and IRANYekan as the primary Persian typography options.
- Define a centralized font configuration so the primary font can be changed globally.
- Use appropriate font weights: Regular, Medium, Bold and ExtraBold where available.
- Avoid inconsistent typography between modules.
- Ensure Persian text, numbers, forms, tables and navigation are readable.
- Provide suitable fallback fonts.
- Load font files efficiently using local assets and optimized WOFF2 formats whenever available.

Example font configuration:

:root {
  --font-primary: "Vazirmatn", sans-serif;
  --font-secondary: "IRANYekan", sans-serif;
}

body {
  font-family: var(--font-primary);
}

3. RTL and Language Support

When Persian is enabled:

- Use RTL layout throughout the interface.
- Correctly align text, forms, menus, icons and navigation.
- Support Persian and Latin text together.
- Handle dates, numbers and currency consistently.
- Avoid hardcoded left/right positioning where logical CSS properties can be used.

The architecture should remain adaptable to LTR languages.

4. Mandatory AJAX Interaction Architecture

All internal interactions must work without full-page reloads.

This is a mandatory project-wide requirement, not an optional enhancement.

Use an SPA architecture or an equivalent AJAX-based navigation and interaction system.

The following operations must not trigger a full-page refresh:

- Navigation between pages and modules.
- Sidebar and menu interactions.
- Opening and closing dialogs, drawers and panels.
- Creating, editing and deleting records.
- Searching, filtering and sorting.
- Pagination and loading additional records.
- Updating cart contents and order information.
- Updating profile and account information.
- Notifications and dynamic status updates.
- Form submission and validation.
- Dashboard data refreshes.
- Switching tabs and internal sections.

Navigation Requirements

- Internal navigation must update content dynamically.
- Browser Back and Forward must work correctly.
- URLs must represent the current page or section.
- Direct links and page reload recovery must be supported.
- Preserve relevant state when navigating between sections where appropriate.
- Avoid duplicate event handlers and memory leaks.

AJAX Technical Requirements

- Use asynchronous requests.
- Validate and authorize every server-side operation.
- Protect requests against CSRF.
- Display loading, success and error states.
- Prevent accidental duplicate submissions.
- Handle network failures gracefully.
- Return structured and consistent responses.
- Update only the necessary interface components.

A full-page reload is permitted only for initial loading or exceptional technical situations where it is genuinely necessary.

5. Design Tokens

Use centralized design tokens for:

- Primary and secondary colors.
- Background and surface colors.
- Text and muted text colors.
- Borders and shadows.
- Typography sizes and weights.
- Spacing and layout dimensions.
- Border radii.
- Transition durations.
- Z-index layers.

Do not introduce arbitrary colors or inconsistent values in individual modules.

The final brand palette must follow confirmed brand assets and preferences.

6. Layout and Responsive Design

Design for:

- Mobile phones.
- Tablets.
- Laptops.
- Desktop monitors.

Requirements:

- Mobile-first implementation.
- Flexible grids and layouts.
- Responsive navigation.
- No unwanted horizontal overflow.
- Touch-friendly controls.
- Consistent spacing and alignment.
- Tables must have a usable mobile presentation.

7. Components

Build reusable components for:

- Buttons.
- Inputs and text areas.
- Select boxes.
- Search fields.
- Cards.
- Tables.
- Navigation menus.
- Sidebars.
- Modals and drawers.
- Dropdowns.
- Tabs.
- Alerts and notifications.
- Pagination.
- Loading indicators.
- Empty states.

Components must have consistent visual and interaction behavior across modules.

8. Forms and Data Entry

- Clear labels and validation messages.
- Inline validation where appropriate.
- Correct input types.
- Proper keyboard behavior on mobile.
- Prevent duplicate submissions.
- Display server-side validation errors.
- Preserve entered data when recoverable errors occur.
- Use AJAX for submission and response handling.

9. Feedback and Interface States

Every dynamic component must support appropriate states:

- Default.
- Hover.
- Focus.
- Active.
- Disabled.
- Loading.
- Success.
- Error.
- Empty.

Never leave users without feedback after an operation.

10. Accessibility

- Semantic HTML.
- Keyboard navigation.
- Visible focus indicators.
- Accessible labels.
- Sufficient contrast.
- Appropriate ARIA attributes.
- Usable controls on touch devices.

11. Performance

- Minimize unnecessary JavaScript and CSS.
- Load assets efficiently.
- Avoid unnecessary database requests.
- Use pagination for large datasets.
- Optimize images and font loading.
- Avoid expensive animations.
- Prevent layout shifts.
- Keep interactions responsive.

12. Implementation Rules

- Use reusable components and shared styles.
- Do not duplicate design logic across modules.
- Do not introduce a new visual system without approval.
- Keep the interface consistent with the central design system.
- Test on mobile and desktop.
- Verify AJAX navigation and browser history.
- Verify RTL behavior when Persian is enabled.
- Check accessibility and performance before approving modules.

13. Definition of Done

A UI/UX implementation is not complete until:

1. It is responsive on mobile and desktop.
2. Vazirmatn and IRANYekan are supported.
3. RTL works correctly when Persian is enabled.
4. Internal navigation works without full-page reloads.
5. AJAX operations handle loading, success and failure.
6. Browser Back and Forward work correctly.
7. Forms have proper validation.
8. Components follow the shared design system.
9. No obvious console errors or interaction conflicts remain.
10. The implementation has been tested and its actual test results documented.

---

Final Rule: These standards apply to every current and future module of OMRAN YAADAK. No module may independently violate the typography, navigation, AJAX, responsiveness or consistency requirements defined in this document.
