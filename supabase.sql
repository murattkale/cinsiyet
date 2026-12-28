-- Supabase > SQL Editor içine yapıştırıp bir kez çalıştır.
create table if not exists public.oylar (
  token uuid primary key,
  pick text not null check (pick in ('kiz', 'erkek')),
  name text not null default '' check (char_length(name) <= 40),
  created_at timestamptz not null default now()
);

-- Tabloya dışarıdan doğrudan erişim yok; yalnızca aşağıdaki iki işlev kullanılır.
alter table public.oylar enable row level security;
revoke all on public.oylar from anon, authenticated;

-- Oy verir ya da aynı tarayıcının oyunu değiştirir.
create or replace function public.oy_ver(p_token uuid, p_pick text, p_name text)
returns void language sql security definer set search_path = '' as $$
  insert into public.oylar (token, pick, name)
  values (p_token, p_pick, left(btrim(coalesce(p_name, '')), 40))
  on conflict (token) do update set pick = excluded.pick, name = excluded.name;
$$;

-- Oyları listeler. Başkalarının token değeri asla dönmez.
create or replace function public.sonuclar(p_token uuid)
returns table (pick text, name text, benim boolean)
language sql stable security definer set search_path = '' as $$
  select o.pick, o.name, o.token = p_token from public.oylar o order by o.created_at;
$$;

revoke execute on function public.oy_ver(uuid, text, text), public.sonuclar(uuid) from public;
grant execute on function public.oy_ver(uuid, text, text), public.sonuclar(uuid) to anon, authenticated;
