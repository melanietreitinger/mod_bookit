@mod @mod_bookit @javascript
Feature: Note and reason for the status of a booked resource
  In order to tell the booking person why a resource is still open or was rejected
  As a service team member
  I need to store a note for resources in progress and a reason for rejected resources

  Background:
    Given the following config values are set as admin:
      | resourcesenabled | 1 | mod_bookit |
    And the following "users" exist:
      | username    | firstname | lastname |
      | susiservice | Susi      | Service  |
      | bookinguser | Bella     | Booker   |
    And the following "courses" exist:
      | fullname | shortname |
      | Course 1 | C1        |
    And the following "roles" exist:
      | shortname   | name         | archetype |
      | serviceteam | Service-Team | student   |
      | requester   | Requester    | student   |
    And the following "role capability" exists:
      | role                             | serviceteam |
      | mod/bookit:addevent              | allow       |
      | mod/bookit:editevent             | allow       |
      | mod/bookit:view                  | allow       |
      | mod/bookit:viewalldetailsofevent | allow       |
      | mod/bookit:managebasics          | allow       |
      | mod/bookit:viewownoverview       | allow       |
    And the following "role capability" exists:
      | role                                | requester |
      | mod/bookit:addevent                 | allow     |
      | mod/bookit:view                     | allow     |
      | mod/bookit:viewownoverview          | allow     |
      | mod/bookit:viewalldetailsofownevent | allow     |
    And the following "course enrolments" exist:
      | user        | course | role        |
      | susiservice | C1     | serviceteam |
      | bookinguser | C1     | requester   |
    And the following "activities" exist:
      | activity | name               | course | idnumber |
      | bookit   | My BookIt Activity | C1     | 1        |
    And the following "mod_bookit > institutions" exist:
      | name                 |
      | Standard-Institution |
    And the following "mod_bookit > rooms" exist:
      | name      | shortname |
      | Note room | NOTE      |
    And the following "mod_bookit > resource_categories" exist:
      | name          |
      | Note category |
    And the following "mod_bookit > resources" exist:
      | name      | category_name |
      | Projector | Note category |
      | Lectern   | Note category |

  Scenario: Service team stores a reason for a rejected resource
    Given the following "mod_bookit > events" exist:
      | name      | username    | startdate                             | enddate                               | bookingstatus | institution |
      | Note exam | bookinguser | ##tomorrow 09:00##%Y-%m-%dT%H:%M:%S## | ##tomorrow 11:00##%Y-%m-%dT%H:%M:%S## | 1             | 1           |
    And the following "mod_bookit > event_resources" exist:
      | event_name | resource_name |
      | Note exam  | Projector     |
    And I log in as "susiservice"
    And I change window size to "large"
    When I open the Bookit event resources of "Note exam" for "My BookIt Activity"
    Then "[data-region='resource-status-note']" "css_element" should not be visible
    When I set the field with xpath "//select[@data-action='update-status']" to "Rejected"
    Then I should see "Reason" in the "Projector" "table_row"
    When I set the field with xpath "//textarea[@data-region='resource-status-note-input']" to "The projector is being repaired"
    And I click on "Save changes" "button" in the "Projector" "table_row"
    Then I should see "Changes saved" in the "Projector" "table_row"
    When I reload the page
    Then the field with xpath "//textarea[@data-region='resource-status-note-input']" matches value "The projector is being repaired"
    And I should see "Reason" in the "Projector" "table_row"

  Scenario: Changing the status drops the previous reason and hides the field
    Given the following "mod_bookit > events" exist:
      | name      | username    | startdate                             | enddate                               | bookingstatus | institution |
      | Note exam | bookinguser | ##tomorrow 09:00##%Y-%m-%dT%H:%M:%S## | ##tomorrow 11:00##%Y-%m-%dT%H:%M:%S## | 1             | 1           |
    And the following "mod_bookit > event_resources" exist:
      | event_name | resource_name | status   | statusnote      |
      | Note exam  | Projector     | rejected | No longer there |
    And I log in as "susiservice"
    And I change window size to "large"
    When I open the Bookit event resources of "Note exam" for "My BookIt Activity"
    Then the field with xpath "//textarea[@data-region='resource-status-note-input']" matches value "No longer there"
    When I set the field with xpath "//select[@data-action='update-status']" to "Confirmed"
    Then "[data-region='resource-status-note']" "css_element" should not be visible
    When I set the field with xpath "//select[@data-action='update-status']" to "In Progress"
    Then I should see "Note" in the "Projector" "table_row"
    And the field with xpath "//textarea[@data-region='resource-status-note-input']" matches value ""
    When I reload the page
    Then the field with xpath "//textarea[@data-region='resource-status-note-input']" matches value ""

  Scenario: Booking person reads note and reason but cannot edit them
    Given the following "mod_bookit > events" exist:
      | name      | username    | startdate                             | enddate                               | bookingstatus | institution |
      | Note exam | bookinguser | ##tomorrow 09:00##%Y-%m-%dT%H:%M:%S## | ##tomorrow 11:00##%Y-%m-%dT%H:%M:%S## | 1             | 1           |
    And the following "mod_bookit > event_resources" exist:
      | event_name | resource_name | status     | statusnote              |
      | Note exam  | Projector     | rejected   | Reserved for another exam |
      | Note exam  | Lectern       | inprogress | Waiting for delivery    |
    And I log in as "bookinguser"
    And I change window size to "large"
    When I open the Bookit event resources of "Note exam" for "My BookIt Activity"
    Then I should see "Reason: Reserved for another exam" in the "Projector" "table_row"
    And I should see "Note: Waiting for delivery" in the "Lectern" "table_row"
    And "[data-region='resource-status-note-input']" "css_element" should not exist
    And "select[data-action='update-status']" "css_element" should not exist

  Scenario: Booking form of a confirmed booking shows the status colour and the reason
    Given the following "mod_bookit > events" exist:
      | name      | username    | startdate                             | enddate                               | bookingstatus | institution |
      | Note exam | bookinguser | ##tomorrow 09:00##%Y-%m-%dT%H:%M:%S## | ##tomorrow 11:00##%Y-%m-%dT%H:%M:%S## | 2             | 1           |
    And the following "mod_bookit > event_resources" exist:
      | event_name | resource_name | status     | statusnote                |
      | Note exam  | Projector     | rejected   | Reserved for another exam |
      | Note exam  | Lectern       | inprogress |                           |
    And I log in as "bookinguser"
    And I change window size to "large"
    When I open the Bookit overview "myevents" for "My BookIt Activity"
    And I open the Bookit event details for "Note exam"
    Then I should see "Reason: Reserved for another exam" in the Bookit event details modal
    And ".modal.show .badge.bookit-resource-status-rejected" "css_element" should exist
    And ".modal.show .badge.bookit-resource-status-inprogress" "css_element" should exist
    And ".modal.show .badge-primary" "css_element" should not exist
