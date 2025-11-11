# Modal/Dialog Quick Reference

## Component Selection

```vue
<!-- Simple confirmation (< 5 fields) -->
<Dialog>
  <DialogContent class="sm:max-w-[425px]">

<!-- Standard form (5-15 fields) -->
<Dialog>
  <DialogContent>

<!-- Long form (15+ fields) or complex layout -->
<Dialog>
  <DialogScrollContent class="max-w-3xl">
```

## Responsive Grid Patterns

```vue
<!-- 2 columns on tablet+ -->
<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

<!-- 3 columns on desktop -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">

<!-- Always stack on mobile, then adapt -->
<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-4">
```

## Button Layouts

```vue
<!-- Standard two-button layout -->
<DialogFooter>
  <Button variant="outline">Cancel</Button>
  <Button>Submit</Button>
</DialogFooter>

<!-- Full-width on mobile (if needed) -->
<DialogFooter>
  <Button variant="outline" class="w-full sm:w-auto">Cancel</Button>
  <Button class="w-full sm:w-auto">Submit</Button>
</DialogFooter>
```

## Width Classes

| Content Type | Class | Width |
|-------------|-------|-------|
| Confirmation | `sm:max-w-[425px]` | 425px |
| Small Form | `sm:max-w-md` | 448px |
| Standard (Default) | `sm:max-w-lg` | 512px |
| Large Form | `max-w-xl` | 576px |
| Complex Form | `max-w-2xl` | 672px |
| Wide Form | `max-w-3xl` | 768px |
| Extra Wide | `max-w-5xl` | 1024px |

## Common Mistakes

❌ **Don't:**
```vue
<!-- Fixed columns without responsive prefix -->
<div class="grid grid-cols-2 gap-4">

<!-- Text center on mobile wastes space -->
<DialogHeader class="text-center sm:text-left">

<!-- No gap on mobile -->
<DialogFooter class="flex-col-reverse sm:flex-row">

<!-- Fixed padding not responsive -->
<DialogContent class="p-6">
```

✅ **Do:**
```vue
<!-- Responsive columns -->
<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

<!-- Left-aligned always -->
<DialogHeader>

<!-- Gap on all breakpoints -->
<DialogFooter>

<!-- Responsive padding (handled by component) -->
<DialogContent>
```

## Touch Targets

Minimum sizes for mobile:
- Buttons: `min-h-[44px] min-w-[44px]`
- Close button: `p-1.5` with icon (≈44px)
- Links/Icons: `p-2` minimum

## Input Fields

```vue
<!-- Prevent iOS auto-zoom -->
<Input
  class="text-base sm:text-sm"
  placeholder="Enter value..."
/>
```

## Screen Size Breakpoints

| Breakpoint | Min Width | Typical Device |
|-----------|-----------|----------------|
| (default) | 0px | Mobile (320px+) |
| `sm:` | 640px | Large mobile |
| `md:` | 768px | Tablet |
| `lg:` | 1024px | Desktop |
| `xl:` | 1280px | Large desktop |

## Testing Sizes

Always test at:
- 320px (iPhone SE)
- 375px (iPhone X)
- 768px (iPad)
- 1280px (Desktop)

## Accessibility Checklist

- [ ] Focus moves to modal on open
- [ ] Escape closes modal
- [ ] Click outside closes modal
- [ ] All interactive elements keyboard accessible
- [ ] Proper ARIA labels on close button
- [ ] Focus trap works correctly
- [ ] Focus returns to trigger on close

## Dark Mode

All components support dark mode automatically. If custom styling:
```vue
<div class="bg-white dark:bg-gray-900 text-gray-900 dark:text-white">
```

## Need Help?

See full documentation: `/docs/MODAL_RESPONSIVE_DESIGN_GUIDE.md`
