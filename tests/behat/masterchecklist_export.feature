@mod @mod_bookit @javascript
Feature: Export the master checklist as PDF with a custom file name
  In order to recognise exported checklists
  As an administrator
  I need to enter a file name for the PDF export

  Background:
    Given I log in as "admin"
    And the following config values are set as admin:
      | checklistenabled | 1 | mod_bookit |
    And the Bookit default roles are imported
    And the Bookit default checklist data exists
    And I log out

  Scenario: The file name can be entered for the PDF format only
    Given I log in as "admin"
    And I change window size to "large"
    And I navigate to "Plugins > Activity modules > BookIt" in site administration
    And I click on "Master checklist" "link"
    When I click on "export-master-checklist-button" "button"
    Then I should see "Export format"
    And I should not see "PDF file name"
    When I click on "PDF" "radio"
    Then I should see "PDF file name"
    When I set the field "PDF file name" to "exam-checklist"
    Then the field "PDF file name" matches value "exam-checklist"
    When I click on "CSV" "radio"
    Then I should not see "PDF file name"
