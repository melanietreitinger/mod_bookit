@mod @mod_bookit @javascript
Feature: Resource amount stays editable after switching rooms in the booking form
  In order to request the right number of resources
  As a service team member
  I need the amount field to unlock as soon as I pick a room in which the resource is available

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
      | name   | shortname |
      | Room P | RP        |
      | Room Q | RQ        |
    And the following "mod_bookit > resource_categories" exist:
      | name       |
      | Switch cat |
    And the following "mod_bookit > resources" exist:
      | name       | category_name | rooms  | amount |
      | Resource P | Switch cat    | Room P | 5      |

  Scenario: Amount can be entered after switching to a room that offers the resource
    Given I log in as "susiservice"
    And I am on "Course 1" course homepage
    And I follow "My BookIt Activity"
    And I change window size to "large"
    When I click on ".ec-addButton" "css_element"
    And I wait "2" seconds
    And I select "Room Q" from the "Room" field
    And I wait "2" seconds
    Then the resource "Resource P" should be disabled in the booking form
    And the "readonly" attribute of "//div[starts-with(@id,'fgroup_id_resourcegroup_')]//input[@type='text']" "xpath_element" should be set
    When I select "Room P" from the "Room" field
    And I wait "2" seconds
    Then the resource "Resource P" should be enabled in the booking form
    And the "readonly" attribute of "//div[starts-with(@id,'fgroup_id_resourcegroup_')]//input[@type='text']" "xpath_element" should not be set
    And the "aria-disabled" attribute of "//div[starts-with(@id,'fgroup_id_resourcegroup_')]//input[@type='text']" "xpath_element" should not be set
    When I click on "//div[starts-with(@id,'fgroup_id_resourcegroup_')]//input[@type='checkbox']" "xpath_element"
    And I set the field with xpath "//div[starts-with(@id,'fgroup_id_resourcegroup_')]//input[@type='text']" to "3"
    Then the field with xpath "//div[starts-with(@id,'fgroup_id_resourcegroup_')]//input[@type='text']" matches value "3"
