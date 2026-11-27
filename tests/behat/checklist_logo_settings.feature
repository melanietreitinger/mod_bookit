@mod @mod_bookit @javascript @_file_upload
Feature: Keep the custom logo for checklist PDF exports
  In order to brand exported checklists
  As an administrator
  I need an uploaded custom logo to stay saved

  Background:
    Given the following config values are set as admin:
      | checklistenabled | 1 | mod_bookit |

  Scenario: An uploaded custom logo is still there after saving and reopening the settings
    Given I log in as "admin"
    And I change window size to "large"
    And I navigate to "Plugins > Activity modules > BookIt" in site administration
    And I click on "Checklist" "link"
    And I set the field "id_pdf_logo_enable" to "Yes"
    And I set the field "id_pdf_logo_source" to "Custom logo"
    # The file picker is found by its complete label: name, setting key and description.
    And I upload "mod/bookit/tests/fixtures/checklist_logo.png" file to "Custom PDF logomod_bookit/pdf_logo_customUpload a custom logo to be used in PDF checklists when \"Custom logo\" is selected above. Supported formats: PNG, JPG, JPEG. Optimal width: 200-400px." filemanager
    When I press "Save changes"
    Then I should see "Changes saved"
    When I reload the page
    Then the field "id_pdf_logo_source" matches value "Custom logo"
    And I should see "checklist_logo.png"
