@mod @mod_bookit @javascript
Feature: Roles that can be assigned to master checklist items
  In order to assign checklist tasks only to people who see the booking
  As an administrator
  I need the Observer role to be left out of checklist items

  Background:
    Given I log in as "admin"
    And the following config values are set as admin:
      | checklistenabled | 1 | mod_bookit |
    And the Bookit default roles are imported
    And the Bookit default checklist data exists
    And I log out

  Scenario: The role selection of a checklist item does not offer Observer
    Given I log in as "admin"
    And I change window size to "large"
    And I navigate to "Plugins > Activity modules > BookIt" in site administration
    And I click on "Master checklist" "link"
    When I click on "add-checklist-item-button" "button"
    Then I should see "Checklist item"
    And the "roleids[]" select box should contain "BookIt_Service-Team"
    And the "roleids[]" select box should contain "BookIt_Booking Person"
    And the "roleids[]" select box should not contain "BookIt_Observer"

  Scenario: The generated default checklist assigns no item to Observer
    Given I log in as "admin"
    And I change window size to "large"
    And I navigate to "Plugins > Activity modules > BookIt" in site administration
    When I click on "Master checklist" "link"
    Then I should see "Reserve room"
    And "BookIt_Service-Team" "text" should exist in the "#mod-bookit-master-checklist-table" "css_element"
    And "BookIt_Observer" "text" should not exist in the "#mod-bookit-master-checklist-table" "css_element"
