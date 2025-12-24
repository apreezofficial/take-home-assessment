# Caching Strategy Documentation

## Overview

This document outlines the caching strategy implemented in the UniLearn application to enhance performance and reduce database load. The caching strategy is designed to efficiently manage frequently accessed data and ensure that the application remains responsive, especially during peak usage times.

## Cache Data Points

The following data points are cached to improve performance:

1. **Student's Enrolled Courses List**
   - Cache Tag: `student.{id}.courses`
   - TTL: 30 minutes

2. **Course Details with Instructor Info**
   - Cache Tag: `course.{id}.details`
   - TTL: 2 hours

3. **Course Enrollment Count**
   - Cache Tag: `course.{id}.stats`
   - TTL: 5 minutes

4. **Instructor's Course List**
   - Cache Tag: `instructor.{id}.courses`
   - TTL: 30 minutes

5. **University-wide Statistics**
   - Cache Tag: `university.stats`
   - TTL: 10 minutes

## Cache Invalidation Rules

To maintain data integrity, the following invalidation rules are applied:

- **When a student enrolls in a course:**
  - Invalidate the student's course list cache.
  - Invalidate the course enrollment count cache.
  - Invalidate the university stats cache.

- **When course details are updated:**
  - Invalidate the course details cache.
  - Invalidate all enrolled students' course lists.

- **When an instructor changes:**
  - Invalidate the course details.
  - Invalidate the old and new instructor's course lists.

## Caching Implementation

### Cache-aside Pattern

The cache-aside pattern is implemented, allowing the application to check the cache before querying the database. If the data is not found in the cache, it is retrieved from the database and stored in the cache for future requests.

### Cache Warming

To improve performance for popular courses (with enrollment greater than 100 students), a cache warming strategy is employed. An Artisan command `php artisan cache:warm-courses` is available to pre-populate the cache with frequently accessed data.

### Cache Clearing

Specific cache tags can be cleared using the Artisan command `php artisan cache:clear-tags {tag1,tag2}`. This allows for targeted cache invalidation without affecting unrelated cached data.

## Repository Caching Decorator

A `CachedCourseRepository` is created to wrap the `CourseRepository`. This decorator transparently handles caching operations, ensuring that data is retrieved from the cache when available, and falls back to the database when necessary.

## Conclusion

The caching strategy implemented in the UniLearn application significantly enhances performance by reducing database load and improving response times. By carefully managing cache data points, invalidation rules, and employing effective caching patterns, the application is well-equipped to handle the demands of a growing user base.