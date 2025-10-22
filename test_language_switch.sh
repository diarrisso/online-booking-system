#!/bin/bash

echo "Testing Language Switching Functionality"
echo "========================================="
echo ""

# Get the app URL
APP_URL=$(php artisan tinker --execute "echo config('app.url');" 2>/dev/null)
echo "App URL: $APP_URL"
echo ""

# Test 1: Check if route is registered
echo "Test 1: Checking if language.switch route is registered..."
php artisan route:list --name=language.switch --json | grep -q "language.switch" && echo "✓ Route is registered" || echo "✗ Route NOT found"
echo ""

# Test 2: Check if SetLocale middleware is active
echo "Test 2: Checking SetLocale middleware..."
grep -q "SetLocale" /home/masin/phpStormProjects/online-booking-system/bootstrap/app.php && echo "✓ SetLocale middleware is registered" || echo "✗ SetLocale middleware NOT found"
echo ""

# Test 3: Check if translations exist
echo "Test 3: Checking translation files..."
for lang in en fr de; do
    if [ -d "/home/masin/phpStormProjects/online-booking-system/lang/$lang" ]; then
        file_count=$(ls /home/masin/phpStormProjects/online-booking-system/lang/$lang/*.php 2>/dev/null | wc -l)
        echo "  ✓ $lang: $file_count translation files"
    else
        echo "  ✗ $lang: NOT found"
    fi
done
echo ""

# Test 4: Check if CSRF token is in blade template
echo "Test 4: Checking CSRF token in blade template..."
grep -q "csrf-token" /home/masin/phpStormProjects/online-booking-system/resources/views/app.blade.php && echo "✓ CSRF token meta tag present" || echo "✗ CSRF token meta tag MISSING"
echo ""

# Test 5: Check if bootstrap.ts configures axios
echo "Test 5: Checking axios CSRF configuration..."
[ -f "/home/masin/phpStormProjects/online-booking-system/resources/js/bootstrap.ts" ] && echo "✓ bootstrap.ts exists" || echo "✗ bootstrap.ts MISSING"
grep -q "X-CSRF-TOKEN" /home/masin/phpStormProjects/online-booking-system/resources/js/bootstrap.ts 2>/dev/null && echo "✓ Axios CSRF config present" || echo "✗ Axios CSRF config MISSING"
echo ""

# Test 6: Check if User model has locale field
echo "Test 6: Checking User model for locale field..."
php artisan tinker --execute "var_dump(Schema::hasColumn('users', 'locale'));" 2>/dev/null | grep -q "true" && echo "✓ users.locale column exists" || echo "✗ users.locale column MISSING"
echo ""

# Test 7: Check if locale is shared via Inertia
echo "Test 7: Checking Inertia locale sharing..."
grep -q "'locale' => App::getLocale()" /home/masin/phpStormProjects/online-booking-system/app/Http/Middleware/HandleInertiaRequests.php && echo "✓ Locale shared via Inertia" || echo "✗ Locale NOT shared via Inertia"
echo ""

echo "========================================="
echo "Summary: All critical components checked"
echo ""
echo "To test manually:"
echo "1. Start dev server: php artisan serve"
echo "2. Open browser and navigate to the app"
echo "3. Click the language switcher (globe icon)"
echo "4. Select a different language"
echo "5. Check if UI text changes"
echo "6. Check browser console for any errors"
