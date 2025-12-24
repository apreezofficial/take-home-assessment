# Assignment Submission System Documentation

## Overview

The Assignment Submission System is designed to facilitate the submission of assignments by students, manage grading workflows, and ensure plagiarism checks are performed on submitted work. This system aims to streamline the process of assignment management for both students and instructors.

## Submission Flow

1. **File Upload**: 
   - Students can upload assignment files in PDF, DOCX, or ZIP formats.
   - The system validates the file type and checks if the submission is made before the deadline.

2. **Storage**:
   - Validated files are uploaded to a private S3 bucket structured as: `submissions/{course_id}/{assignment_id}/{student_id}/`.

3. **Plagiarism Check**:
   - A simulated plagiarism check is performed with a delay to mimic processing time.
   - The system calculates a similarity percentage (randomly generated for simulation purposes).

4. **Notifications**:
   - Instructors are notified of new submissions via email.

5. **Cache Updates**:
   - Relevant caches are updated to reflect new submissions.

## Business Rules

- **Deadline Enforcement**: 
  - Students cannot submit assignments after the specified deadline.
  
- **Submission Limitations**: 
  - Only one active submission per student per assignment is allowed.
  - Students can resubmit before the deadline, with previous submissions archived.

- **Instructor Access**: 
  - Instructors can download submissions using presigned URLs for secure access.

## Caching Strategy

- **Cache Tags**:
  - Assignment submissions list per assignment is cached with the tag: `assignment.{id}.submissions`.
  - Individual submission details are cached with the tag: `submission.{id}`.

- **Invalidation**:
  - Caches are invalidated when a new submission or grade is added to ensure data consistency.

## Testing S3 Integration

To test S3 integration without hitting AWS, the following strategies can be employed:

- **Mocking**: Use mocking libraries to simulate S3 interactions in unit tests.
- **Local Storage**: Configure the application to use local storage for testing purposes, allowing for file uploads and retrieval without actual S3 calls.

## Conclusion

The Assignment Submission System is a critical component of the UniLearn platform, ensuring that assignment submissions are handled efficiently and securely while providing necessary features for both students and instructors.