@mod @mod_bookit @javascript
Feature: Open the checklist of a booking from the booking form
  In order to reach the checklist of my booking quickly
  As a booking person or examiner
  I need a checklist button next to the action buttons of the booking form

  Background:
    Given the following "users" exist:
      | username    | firstname | lastname |
      | bookinguser | Bella     | Booker   |
      | examineruser | Erik     | Examiner |
    And the following "courses" exist:
      | fullname | shortname |
      | Course 1 | C1        |
    And the following "roles" exist:
      | shortname         | name               | archetype |
      | bookitparticipant | Bookit Participant | student   |
    And the following "role capability" exists:
      | role                                | bookitparticipant |
      | mod/bookit:view                     | allow             |
      | mod/bookit:addevent                 | allow             |
      | mod/bookit:viewownoverview          | allow             |
      | mod/bookit:viewalldetailsofownevent | allow             |
    And the following "course enrolments" exist:
      | user         | course | role              |
      | bookinguser  | C1     | bookitparticipant |
      | examineruser | C1     | bookitparticipant |
    And the following "activities" exist:
      | activity | name               | course | idnumber |
      | bookit   | My BookIt Activity | C1     | 1        |
    And the following "mod_bookit > institutions" exist:
      | name                 |
      | Standard-Institution |
    And the following "mod_bookit > rooms" exist:
      | name         | shortname | seats |
      | Default room | DEF       | 0     |
    And the following config values are set as admin:
      | checklistenabled | 1 | mod_bookit |

  Scenario: The checklist button sits in front of the action buttons and opens the checklist of the booking
    Given the following "mod_bookit > events" exist:
      | name             | username    | personincharge_username | startdate                            | enddate                               | bookingstatus | institution |
      | Editable booking | bookinguser | bookinguser             | ##tomorrow noon##%Y-%m-%dT%H:%M:%S## | ##tomorrow 14:00##%Y-%m-%dT%H:%M:%S## | 0             | 1           |
    When I log in as "bookinguser"
    And I open the Bookit overview "myevents" for "My BookIt Activity"
    And I open the Bookit event details for "Editable booking"
    Then "Checklist" "link" should exist in the ".modal.show .modal-footer" "css_element"
    And "Checklist" "link" should not exist in the ".modal.show .modal-body" "css_element"
    And "Checklist" "link" should appear before "Save changes" "button" in the ".modal.show .modal-footer" "css_element"
    And "Checklist" "link" should appear before "Close and discard changes" "button" in the ".modal.show .modal-footer" "css_element"
    When I click on "Checklist" "link" in the ".modal.show .modal-footer" "css_element"
    Then I should see "Checklist for Event: Editable booking"

  Scenario: An examiner who may only read the booking still gets the checklist button
    Given the following "mod_bookit > events" exist:
      | name              | username    | personincharge_username | otherexaminer_usernames | startdate                            | enddate                               | bookingstatus | institution |
      | Booking in review | bookinguser | bookinguser             | examineruser            | ##tomorrow noon##%Y-%m-%dT%H:%M:%S## | ##tomorrow 14:00##%Y-%m-%dT%H:%M:%S## | 1             | 1           |
    When I log in as "examineruser"
    And I open the Bookit overview "myevents" for "My BookIt Activity"
    And I open the Bookit event details for "Booking in review"
    Then "Checklist" "link" should exist in the ".modal.show .modal-footer" "css_element"
    And "Checklist" "link" should not exist in the ".modal.show .modal-body" "css_element"
    And the Bookit event details control "name" should be disabled
    When I click on "Checklist" "link" in the ".modal.show .modal-footer" "css_element"
    Then I should see "Checklist for Event: Booking in review"

  Scenario: A new booking has no checklist button
    When I log in as "bookinguser"
    And I am on the "My BookIt Activity" "bookit activity" page
    And I click on "Request booking" "button"
    Then I should see "" in the ".modal.show" "css_element"
    And "Checklist" "link" should not exist in the ".modal.show" "css_element"
