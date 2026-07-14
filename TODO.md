# TODO - AR-PROJECT UI & Lesson Updates

## Step 1: Navbar + auth UI
- [ ] Update `resources/views/layouts/app.blade.php`:
  - [ ] Place **Dashboard** beside **Contact** in navbar (order: Home | Features | Subjects | About | Contact | Dashboard | Login)
  - [ ] Ensure **Dashboard is NOT** styled like a button (remove `button-glow`)
  - [ ] Restore **Welcome, Apparao** + **Logout** button beside the welcome username section (previous working UI)

## Step 2: Login gradient styling only
- [ ] Update `resources/css/app.css` to apply gradient styling only to Login

## Step 3: Premium lesson pages
- [ ] Replace old content block in `resources/views/lessons/generic.blade.php` with new premium futuristic lesson content layout
  - [ ] Lesson title
  - [ ] Professional subject explanation
  - [ ] 15 educational points per lesson (must match the clicked lesson topic)

  - [ ] Subject-specific theory content
  - [ ] AR learning explanation
  - [ ] Important concepts section
  - [ ] Real educational content based on lesson topic
  - [ ] Add **View AR** button with gradient + hover + glow + rounded modern UI

## Step 4: Courses & lessons fixes
- [ ] Confirm Courses page displays all lessons (12 per subject)
- [ ] Ensure subject lesson cards link to dedicated lesson details page correctly

## Step 5: Features section UI
- [ ] Reduce feature image widths
- [ ] Make feature cards uniform (equal height/width)
- [ ] Keep images compact/professional
- [ ] Maintain responsive horizontal scrolling

## Step 6: Cleanup/testing
- [ ] Run UI checks:
  - [ ] Navbar order + styling
  - [ ] Welcome/Logout
  - [ ] Subjects pages show 12 lessons
  - [ ] Lesson pages show premium content + View AR button
  - [ ] Features layout/performance

