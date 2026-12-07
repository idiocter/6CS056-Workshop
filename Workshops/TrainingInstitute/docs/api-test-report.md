# Workshop 3 API test report

[Workshop3 branch on GitHub](https://github.com/idiocter/6CS056-Workshop/tree/Workshop3/Workshops/TrainingInstitute)

The requests were sent with Playwright to a local Laravel server backed by the `workshop3` MySQL database. The screenshots show the recorded HTTP statuses and JSON bodies. Both runs create a sample record, confirm it appears in the collection and detail endpoints, update it, reject an invalid request, delete it, and confirm it is gone.

## Students

The student update uses PUT. The response includes the formatted date of birth and derived age.

![Student API requests and responses](students-api.png)

## Courses

The course update uses PATCH with the required course fields. The response preserves the fee as a two-decimal string and reports the active state as a boolean.

![Course API requests and responses](courses-api.png)

The automated suite also checks duplicate student emails, invalid course values, and the original Blade workflows. Run `php artisan test` from the Workshop 3 folder.
