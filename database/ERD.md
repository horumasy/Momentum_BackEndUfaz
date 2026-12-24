# ERD

- USERS (1) —— (N) TASKS
- CATEGORIES (1) —— (N) TASKS
- STATUSES (1) —— (N) TASKS
- PRIORITIES (1) —— (N) TASKS
- TASKS (N) —— (N) TAGS through TASKS_TAGS

`TASKS.userID` is mandatory and references `USERS.userID`. All task repository operations filter by the authenticated user ID. The built-in sample user owns the seeded example tasks and is opened in read-only mode.
