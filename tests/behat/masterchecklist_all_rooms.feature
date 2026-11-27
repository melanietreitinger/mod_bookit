@mod @mod_bookit @javascript
Feature: Show master checklist items that are valid for all rooms
  In order to read the room column of the master checklist at a glance
  As an administrator
  I need an item for every room to be shown as "All rooms", also after reloading the page

  Background:
    Given I log in as "admin"
    And the following config values are set as admin:
      | checklistenabled | 1 | mod_bookit |
    And the Bookit default roles are imported
    And the Bookit default checklist data exists
    And the Bookit legacy test rooms exist
    And I log out

  Scenario: An item for every room keeps the "All rooms" label after a reload
    Given I log in as "admin"
    And I change window size to "large"
    And I navigate to "Plugins > Activity modules > BookIt" in site administration
    And I click on "Master checklist" "link"
    And I click on "add-checklist-item-button" "button"
    And I set the following fields to these values:
      | Checklist item name | Item for every room |
      | Checklist category  | Exam Preparation    |
    And I set the field "roomids[]" to "Default room, Lecture Hall A, Seminar Room B, Computer Lab"
    And I set the field "roleids[]" to "BookIt_Booking Person"
    When I press "Save changes"
    Then "All rooms" "text" should exist in the "Item for every room" "table_row"
    When I reload the page
    Then "All rooms" "text" should exist in the "Item for every room" "table_row"
    And "LH-A" "text" should not exist in the "Item for every room" "table_row"

  Scenario: An item for a single room keeps showing that room after a reload
    Given I log in as "admin"
    And I change window size to "large"
    And I navigate to "Plugins > Activity modules > BookIt" in site administration
    And I click on "Master checklist" "link"
    And I click on "add-checklist-item-button" "button"
    And I set the following fields to these values:
      | Checklist item name | Item for one room |
      | Checklist category  | Exam Preparation  |
    And I set the field "roomids[]" to "Lecture Hall A"
    And I set the field "roleids[]" to "BookIt_Booking Person"
    When I press "Save changes"
    Then "LH-A" "text" should exist in the "Item for one room" "table_row"
    When I reload the page
    Then "LH-A" "text" should exist in the "Item for one room" "table_row"
    And "All rooms" "text" should not exist in the "Item for one room" "table_row"
