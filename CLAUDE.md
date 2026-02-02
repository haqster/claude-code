# CLAUDE.md - AI Assistant Guidelines

This file provides context and guidelines for AI assistants (like Claude) working with this codebase.

## Project Overview

**Repository:** claude-code
**Purpose:** [Add project description here as the project develops]
**Status:** New/Initial setup

## Repository Structure

```
claude-code/
├── CLAUDE.md          # This file - AI assistant guidelines
└── [project files]    # To be added as project develops
```

## Development Guidelines

### Code Style & Conventions

- Follow consistent naming conventions throughout the codebase
- Write clear, self-documenting code with meaningful variable/function names
- Add comments only when the logic isn't self-evident
- Keep functions focused and single-purpose
- Prefer explicit over implicit behavior

### Git Workflow

1. **Branch Naming:** Use descriptive branch names (e.g., `feature/add-auth`, `fix/login-bug`)
2. **Commits:** Write clear, concise commit messages describing the "why" not just the "what"
3. **Pull Requests:** Include a summary and test plan in PR descriptions

### Testing

- Write tests for new functionality
- Run existing tests before committing changes
- Ensure all tests pass before pushing

## AI Assistant Instructions

### Before Making Changes

1. **Read First:** Always read relevant files before proposing changes
2. **Understand Context:** Review related code to understand patterns and conventions
3. **Check Dependencies:** Understand how changes might affect other parts of the codebase

### When Making Changes

1. **Minimal Changes:** Only modify what's necessary to accomplish the task
2. **Avoid Over-Engineering:** Keep solutions simple and focused
3. **Security First:** Never introduce security vulnerabilities (XSS, injection, etc.)
4. **No Breaking Changes:** Preserve existing functionality unless explicitly asked to change it
5. **Follow Existing Patterns:** Match the style and conventions already in use

### After Making Changes

1. **Test:** Verify changes work as expected
2. **Review:** Check for unintended side effects
3. **Document:** Update relevant documentation if needed

## Common Tasks

### Adding New Features

1. Understand requirements fully before starting
2. Plan the implementation approach
3. Implement in small, testable increments
4. Add appropriate tests
5. Update documentation as needed

### Fixing Bugs

1. Reproduce the issue first
2. Identify the root cause
3. Fix the underlying problem, not just symptoms
4. Add test coverage to prevent regression
5. Verify the fix doesn't break other functionality

### Code Review

- Check for correctness and potential bugs
- Verify code follows project conventions
- Look for security issues
- Ensure adequate test coverage
- Confirm documentation is updated

## Important Files

| File | Purpose |
|------|---------|
| `CLAUDE.md` | AI assistant guidelines (this file) |
| `README.md` | Project documentation (to be added) |
| `package.json` | Dependencies and scripts (if Node.js project) |

## Notes for AI Assistants

- **Ask Questions:** If requirements are unclear, ask for clarification
- **Be Conservative:** When in doubt, make smaller changes
- **Explain Reasoning:** Share your thought process when making decisions
- **Respect Boundaries:** Don't make changes outside the requested scope
- **Stay Updated:** This file will evolve as the project grows

---

*Last updated: 2026-02-02*
