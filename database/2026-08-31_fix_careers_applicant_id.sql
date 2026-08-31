-- The existing Careers inquiry workflow inserts into applicant without an ID.
ALTER TABLE `applicant`
  ADD PRIMARY KEY (`ID`),
  MODIFY `ID` int(11) unsigned NOT NULL AUTO_INCREMENT;
