# HummingBirdCafe Sri Lanka — AI Team Starter Pack

This pack configures a small OpenCode team for a **full Laravel application**.

## Agreed technology and coding conventions

- Laravel full-stack application using Blade views.
- Bootstrap 5 for layout and components. Do not use Tailwind CSS.
- JavaScript with jQuery AJAX for asynchronous interactions.
- Use Laravel named routes. Do not hardcode route URL paths in JavaScript or HTML.
- AJAX updates should replace only the relevant page section/Blade partial, not reload the entire page.
- Put application/business logic in Laravel controllers, as requested.
- Use Eloquent models and relationships for database access and relationships.
- Do not introduce service or repository layers unless the project manager explicitly approves them.
- Use single-line comments only. Do not write block comments or PHPDoc comment blocks.
- MySQL database.
- Payment gateway integration is out of the initial scope. Record orders and payment status in a way that allows payment integration later.

## Installation

Copy the contents of this pack into the root of your existing Laravel project, preserving the folders:

- `AGENTS.md`
- `.opencode/agents/`
- `docs/`

Do not overwrite an existing `.env` or application code.

## Start OpenCode

From the Laravel project root:

```powershell
opencode
```

Use the main `build` agent and ask it to delegate the first task to `cafe-designer`.

Example:

```text
Read AGENTS.md and docs/requirements/project-brief.md.
Use the cafe-designer subagent to review the project requirements and prepare
the design documents listed in docs/design/README.md.
Use the available UX/UI design skill before producing the design.
Do not modify application code. Ask me to approve the design package.
```

After design approval, ask `cafe-developer` to prepare the Laravel implementation plan. After that plan is approved, implement one milestone at a time. Use `cafe-qa` to test each completed milestone.

## UX/UI skills

The designer instructions require the agent to discover and use an installed UX/UI or frontend-design skill through OpenCode's skill mechanism. The agent must not claim a skill was used if it was unavailable. If no relevant skill is installed, it must tell you the exact missing skill and continue only with your approval.

OpenCode skill files commonly live in `.opencode/skills/<skill-name>/SKILL.md`. This pack does not pretend to include a third-party skill that has not actually been installed.

## Important

The Markdown files are the project instructions and design/technical starting documents. They do not create the Laravel application features by themselves. The Developer agent must inspect your existing Laravel version and code before changing anything.
