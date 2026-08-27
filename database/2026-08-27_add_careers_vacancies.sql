-- Store the number of available positions separately from the career title.
-- Existing trailing counts such as "Accounting Assistants (5)" are preserved
-- in vacancies_available and removed from job_title.

ALTER TABLE `careers`
  ADD COLUMN `vacancies_available` smallint(5) unsigned NOT NULL DEFAULT 1
  AFTER `job_title`;

UPDATE `careers`
SET
  `vacancies_available` = CAST(
    SUBSTRING_INDEX(SUBSTRING_INDEX(TRIM(`job_title`), ')', 1), '(', -1)
    AS UNSIGNED
  ),
  `job_title` = RTRIM(
    LEFT(
      TRIM(`job_title`),
      LENGTH(TRIM(`job_title`))
        - LENGTH(SUBSTRING_INDEX(TRIM(`job_title`), '(', -1))
        - 1
    )
  )
WHERE TRIM(`job_title`) REGEXP '\\([0-9]+\\)$';
