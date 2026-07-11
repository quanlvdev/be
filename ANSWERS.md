# Answers

## 4.1 Performance

### 1. How would you improve the performance of `GET /api/tasks` for 1,000,000+ tasks?

- Use server-side pagination (cursor pagination for very large datasets).
- Add indexes for frequently filtered columns such as `status`, `assigned_to`, and `due_date`.
- Use eager loading for the assignee relationship to avoid N+1 queries.
- Return only the fields required by the frontend.
- Limit the maximum `per_page` value.
- Optimize search with full-text indexes or a search engine if needed.
- Cache frequently accessed data where appropriate.
- Monitor slow queries and optimize them based on actual usage.

---

## 4.1 Security

### 2. How would you secure this Laravel API + Vue SPA?

- Validate all requests using Laravel Form Requests.
- Use Eloquent and parameter binding to prevent SQL injection.
- Protect task actions with authorization policies.
- Hash passwords using Laravel's built-in hashing.
- Use HTTPS in production.
- Store and revoke Sanctum tokens securely.
- Restrict CORS to trusted frontend origins.
- Prevent XSS by avoiding unsafe HTML rendering.
- Apply rate limiting to login and other sensitive endpoints.

---

## 4.2 TypeScript / Vue

### 1. What are the main benefits of using TypeScript in a Vue 3 SPA?

- Provides better type safety.
- Catches common errors during development.
- Improves IDE autocomplete and refactoring.
- Makes API models and component props easier to maintain.

### 2. Example using `<script setup lang="ts">`

```vue
<script setup lang="ts">
type TaskStatus = 'todo' | 'in_progress' | 'done'

interface Props {
  title: string
  status: TaskStatus
}

const props = defineProps<Props>()
</script>

<template>
  <div>
    <h3>{{ props.title }}</h3>
    <p>{{ props.status }}</p>
  </div>
</template>
```

---

## Assumptions and Simplifications

- Authentication is implemented using Laravel Sanctum.
- Test users are created by database seeders.
- Tasks use soft deletes.
- Pagination and filtering are handled by the backend.
