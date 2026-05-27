module.exports = {
  extends: ['stylelint-config-standard-scss'],
  rules: {
    'at-rule-no-unknown': null,
    'scss/at-rule-no-unknown': true,
    'font-family-no-missing-generic-family-keyword': true,
    'no-descending-specificity': true,
    'block-no-empty': true,
    'no-duplicate-selectors': true,
    'font-family-no-duplicate-names': true,
    'selector-class-pattern': '^[a-z][a-z0-9]*(?:-[a-z0-9]+)*(?:__[a-z0-9]+(?:-[a-z0-9]+)*)?(?:--[a-z0-9]+(?:-[a-z0-9]+)*)?$',
    'no-empty-source': null,
    'selector-id-pattern': null,
  },
};
