# Queue Architecture

## Overview

This document outlines the architecture for handling queues within the UniLearn application. The queue system is designed to manage background tasks efficiently, ensuring that the application remains responsive while processing time-consuming operations.

## Queue Configuration

The application utilizes Laravel's built-in queue system, configured in the `config/queue.php` file. The following queue connections are defined:

- **Default Queue**: Handles general background tasks.
- **Critical Queue**: For high-priority jobs that require immediate processing.
- **Email Queue**: Specifically for sending emails, ensuring that email sending does not block other processes.
- **Low Queue**: For less critical tasks that can be processed at a lower priority.

## Job Structure

Each job in the application is designed to handle a specific task. The following jobs are implemented:

1. **UploadToS3Job**: Handles the uploading of files to AWS S3.
2. **ExtractMetadataJob**: Extracts metadata from uploaded files, such as file size and duration.
3. **GenerateThumbnailJob**: Generates thumbnails for video files or the first page of PDFs.
4. **NotifyStudentsJob**: Sends notifications to students regarding new course materials.
5. **PlagiarismCheckJob**: Simulates a plagiarism check on submitted assignments.

## Job Processing Pipeline

The job processing pipeline is structured to ensure that each step of a task is handled asynchronously. For example, when an instructor uploads a course material, the following sequence occurs:

1. **Validate File**: The file type and size are validated synchronously.
2. **Upload to S3**: The file is uploaded to S3 as a queued job.
3. **Extract Metadata**: Metadata extraction is performed in a separate queued job.
4. **Generate Thumbnail**: A thumbnail is generated in another queued job.
5. **Notify Students**: Students are notified via email in a queued job.

## Error Handling

To ensure robustness, the following error handling strategies are implemented:

- **Retry Mechanism**: Failed jobs are retried up to three times with exponential backoff.
- **Logging**: All failures are logged with full context to facilitate debugging.
- **Notifications**: Instructors are notified of any errors that occur during job processing.

## Monitoring

A job monitoring dashboard is available to track the status of queued jobs. This dashboard displays:

- Pending jobs per queue
- Count of failed jobs
- Last 10 completed batch operations
- Average processing time for jobs

## Conclusion

The queue architecture in the UniLearn application is designed to efficiently manage background tasks, ensuring that the application remains responsive while processing time-consuming operations. By utilizing Laravel's queue system, the application can handle high volumes of tasks without compromising performance.