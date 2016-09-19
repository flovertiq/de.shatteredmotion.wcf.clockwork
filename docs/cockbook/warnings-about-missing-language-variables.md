Warnings About Missing Language Variables
=========================================

WoltLab Suite Core does not provide any reliable way to observe missing
language variables. You may follow this instructions to manually edit source
files to add warnings to clockwork when a requested language variable does not
exist.

**Warning**: Changing source files is generally not recommended. Your changes
may get overwritten when updating the framework. *Only follow this
instructions, if you know what you are doing and only in a development
environment*.

1. Open the file `lib/data/language/Language.class.php` within the installation
   directory of WoltLab Suite Core.

2. Navigate to the `get()` method (around line 82). Search for the following
   snipped:

   ```php
   // return language variable
   if (isset($this->items[$item])) {
       return $this->items[$item];
   }
   ```

   Append the following call after that snipped:

   ```php
   \wcf\util\ClockworkLanguageUtil::handle($item, $optional);
   ```

By default, optional language variables will be reported as notices in
Clockwork as they might not be missing intentionally. You can ignore optional
variables by passing `false` as third parameter to the added method call in
step 2.
