# Dosbros on the Cuciin system

## Intent
Turn this application into the website and order system of DosbrosShoes, a shoe
and bag laundry. The engine (accounts, admin, couriers, payments, tracking,
chat) stays. The brand, the home page, the services and the ordering flow change.

## Goals
- Every page carries the Dosbros name, logo and green palette.
- The home page has the Dosbros sections: hero, price list, about,
  before/after, testimonials, tracking, opening hours and contact. An admin can
  edit its text, photos and contact details.
- The 11 Dosbros services replace the per-kilogram services.
- A customer orders several services at once, sees the total straight away and
  can pay without waiting, unless a price has to be checked first.

## Not now
Treatment recommendation, GPS map, wash reminders and shipping cost.

## Rules
- A service has a category and a "starting from" flag.
- Fixed prices are billed when the order is placed. If any item is "starting
  from", the order stays "Belum Dihitung" until an admin confirms the price.
- Prices always come from the database, never from the browser.
- Handover is pickup by courier or drop-off at the outlet. Only pickup needs an
  address and a time slot.
- Statuses: Diterima, Dijemput, Dicek, Dikerjakan, Siap, Diantar, Selesai, Batal.
  Existing orders keep their status. Drop-off orders skip Dijemput.
- Visitors can fill in the order form. Login is asked for at the end and the
  choices survive it.
- Testimonials and numbers appear only when an admin has entered real ones.
- Old per-kilogram services become inactive, not deleted, so old orders still work.

## Approaches
1. Rebrand this repository and site (chosen by the owner). One system to
   maintain; the general laundry version leaves the site.
2. A separate copy for Dosbros. Keeps Cuciin, but every fix is done twice.
3. One application serving both brands. Most flexible, far more work.

## Left to the builder
Layout details, copy wording and internal structure.
